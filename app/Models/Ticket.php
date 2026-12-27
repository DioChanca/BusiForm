<?php

namespace App\Models;

use App\Support\CicloTicket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Ticket extends Model
{
    protected $fillable = ['numero', 'autor_id', 'departamento_destino_id', 'responsavel_id', 'assunto', 'descricao', 'estado', 'prazo_em', 'fechado_em'];
    protected $attributes = ['estado' => 'aberto'];

    protected function casts(): array { return ['prazo_em' => 'datetime', 'fechado_em' => 'datetime']; }

    /** Cria o pedido com o número nome_apelido_departamento_AAAAMMDD_HHMM. */
    public static function abrir(Utilizador $autor, array $dados): self
    {
        $nomes = preg_split('/\s+/', trim($autor->nome));
        $base = implode('_', [
            Str::slug($nomes[0]),
            Str::slug(end($nomes)),
            Str::slug($autor->departamento?->nome ?? 'sem-departamento'),
            now('Europe/Lisbon')->format('Ymd_Hi'),
        ]);

        // Dois pedidos no mesmo minuto recebem um sufixo (_2, _3, ...).
        for ($n = 1; ; $n++) {
            $numero = $n === 1 ? $base : $base.'_'.$n;

            if (static::where('numero', $numero)->exists()) {
                continue;
            }

            try {
                return DB::transaction(fn () => static::create(['numero' => $numero, 'autor_id' => $autor->id] + $dados));
            } catch (UniqueConstraintViolationException $e) {
                if ($n > 50) {
                    throw $e;
                }
            }
        }
    }

    public function scopeEnvolvendo(Builder $consulta, Utilizador $utilizador): void
    {
        $consulta->where(function (Builder $q) use ($utilizador) {
            $q->where('autor_id', $utilizador->id)
                ->orWhere('responsavel_id', $utilizador->id)
                ->orWhereHas('destinatarios', fn (Builder $q) => $q->whereKey($utilizador->id));

            if ($utilizador->departamento_id) {
                $q->orWhere('departamento_destino_id', $utilizador->departamento_id);
            }
        });
    }

    public function envolve(Utilizador $utilizador): bool
    {
        return $this->autor_id === $utilizador->id || $this->responsavel_id === $utilizador->id || $this->destinadoA($utilizador);
    }

    public function destinadoA(Utilizador $utilizador): bool
    {
        return ($this->departamento_destino_id !== null && $this->departamento_destino_id === $utilizador->departamento_id)
            || $this->destinatarios->contains('id', $utilizador->id);
    }

    /** Depois de assumido, só o responsável trata o pedido. Se a conta dele for desativada, volta aos destinos. */
    public function tratavelPor(Utilizador $utilizador): bool
    {
        if ($this->estado === 'fechado') {
            return false;
        }

        return $this->responsavel ? $this->responsavel->is($utilizador) : $this->destinadoA($utilizador);
    }

    /** Quem deve ser avisado do lado de quem trata o pedido. */
    public function quemTrata(): Collection
    {
        if ($this->responsavel) {
            return collect([$this->responsavel]);
        }

        $departamento = $this->departamento_destino_id
            ? Utilizador::where('departamento_id', $this->departamento_destino_id)->get()
            : collect();

        return $this->destinatarios()->get()->concat($departamento)->unique('id')->values();
    }

    public function guardarAnexos(array $ficheiros): void
    {
        foreach ($ficheiros as $ficheiro) {
            $this->anexos()->create([
                'disco' => 'local',
                'caminho' => Storage::disk('local')->putFile('tickets/'.$this->numero, $ficheiro),
                'nome_original' => Str::limit($ficheiro->getClientOriginalName(), 200, ''),
                'mime_type' => $ficheiro->getMimeType(),
                'tamanho_bytes' => $ficheiro->getSize(),
                'sha256' => hash_file('sha256', $ficheiro->getRealPath()),
            ]);
        }
    }

    public function situacaoPrazo(): string
    {
        return CicloTicket::situacaoPrazo($this->prazo_em, now(), $this->fechado_em);
    }

    public function autor() { return $this->belongsTo(Utilizador::class, 'autor_id')->withTrashed(); }
    public function departamentoDestino() { return $this->belongsTo(Departamento::class, 'departamento_destino_id')->withTrashed(); }
    public function destinatarios() { return $this->belongsToMany(Utilizador::class, 'ticket_destinatarios')->withTimestamps(); }
    public function responsavel() { return $this->belongsTo(Utilizador::class, 'responsavel_id'); }
    public function mensagens() { return $this->hasMany(TicketMensagem::class)->oldest()->oldest('id'); }
    public function anexos() { return $this->hasMany(Anexo::class); }
    public function equipamentos() { return $this->belongsToMany(Equipamento::class, 'ticket_equipamento')->withTrashed()->withTimestamps(); }
}
