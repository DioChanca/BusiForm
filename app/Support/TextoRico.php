<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Texto do editor visual. O HTML recebido nunca é aproveitado: é lido e escrito de novo,
 * só com as formatações permitidas, tanto ao guardar como ao mostrar.
 */
final class TextoRico
{
    public const NOME_IMAGEM = '[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}\.(?:png|jpg)';

    private const MAX_IMAGENS = 20;
    private const MAX_BYTES_IMAGEM = 5 * 1024 * 1024;
    private const MAX_PROFUNDIDADE = 60;

    private const BLOCOS = [
        'p' => 'p', 'div' => 'p', 'pre' => 'p', 'tr' => 'p', 'h1' => 'h2', 'h2' => 'h2', 'h3' => 'h3', 'h4' => 'h3', 'h5' => 'h3', 'h6' => 'h3',
        'ul' => 'ul', 'ol' => 'ol', 'li' => 'p', 'blockquote' => 'blockquote',
        'table' => 'p', 'tbody' => 'p', 'thead' => 'p', 'tfoot' => 'p', 'section' => 'p', 'article' => 'p', 'header' => 'p', 'footer' => 'p', 'main' => 'p',
    ];
    private const LINHA = ['strong' => 'strong', 'b' => 'strong', 'em' => 'em', 'i' => 'em', 'u' => 'u'];
    private const IGNORAR = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template', 'noscript', 'textarea', 'select', 'button', 'title', 'head', 'meta', 'link'];

    /** @var array<string, string> imagens novas: nome => conteúdo do ficheiro */
    public array $imagens = [];

    private function __construct(private string $modo, private ?int $subsecaoId) {}

    /** Prepara o texto para guardar; as imagens novas ficam em $imagens. */
    public static function guardar(?string $texto, ?int $subsecaoId, ?array &$imagens = null): ?string
    {
        $leitor = new self('guardar', $subsecaoId);
        $html = $leitor->converter($texto);
        $imagens = $leitor->imagens;

        return $html === '' ? null : $html;
    }

    public static function mostrar(?string $texto, int $subsecaoId): string
    {
        return (new self('mostrar', $subsecaoId))->converter($texto);
    }

    /** Igual a mostrar, mas mantém as imagens ainda por guardar (formulário devolvido com erros). */
    public static function editar(?string $texto, ?int $subsecaoId): string
    {
        return (new self('editar', $subsecaoId))->converter($texto);
    }

    /** @return string[] nomes das imagens usadas num texto já guardado */
    public static function imagensUsadas(?string $html): array
    {
        preg_match_all('/src="imagem:('.self::NOME_IMAGEM.')"/', (string) $html, $m);

        return array_unique($m[1]);
    }

    private function converter(?string $texto): string
    {
        $texto = trim((string) $texto);

        if ($texto === '') {
            return '';
        }

        // Textos anteriores ao editor são simples: mantêm-se tal como foram escritos.
        if (! preg_match('/^<(p|div|h[1-6]|ul|ol|blockquote)[\s>]/i', $texto)) {
            return '<p>'.str_replace(["\r\n", "\n"], '<br>', $this->texto($texto)).'</p>';
        }

        $documento = new DOMDocument;
        $documento->loadHTML('<?xml encoding="UTF-8"><html><body>'.$texto.'</body></html>', LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET | LIBXML_PARSEHUGE);
        $corpo = $documento->getElementsByTagName('body')->item(0);
        $html = $corpo ? $this->blocos($corpo, 0) : '';

        // Sem texto nem imagens não há nada para guardar.
        return trim(strip_tags($html, '<img>'), " \n\u{A0}") === '' ? '' : $html;
    }

    private function blocos(DOMNode $no, int $nivel): string
    {
        if ($nivel > self::MAX_PROFUNDIDADE) {
            return '<p>'.$this->texto($no->textContent).'</p>';
        }

        $html = $linha = '';
        $fechar = function () use (&$html, &$linha) {
            if (trim($linha) !== '') {
                $html .= '<p>'.trim($linha).'</p>';
            }
            $linha = '';
        };

        foreach ($no->childNodes as $filho) {
            $nome = $filho instanceof DOMElement ? strtolower($filho->tagName) : null;

            if ($nome === null || (! isset(self::BLOCOS[$nome]) && ! $this->temBlocos($filho))) {
                $linha .= $this->linha($filho, $nivel + 1);
                continue;
            }

            $fechar();

            if (in_array($nome, self::IGNORAR, true)) {
                continue;
            }

            $destino = self::BLOCOS[$nome] ?? 'p';
            $html .= match (true) {
                in_array($destino, ['ul', 'ol'], true) => $this->lista($filho, $destino, $nivel + 1),
                $destino === 'blockquote' => ($dentro = $this->blocos($filho, $nivel + 1)) === '' ? '' : "<blockquote>$dentro</blockquote>",
                $this->temBlocos($filho) => $this->blocos($filho, $nivel + 1),
                default => ($dentro = trim($this->linhas($filho, $nivel + 1))) === '' ? '' : "<$destino>$dentro</$destino>",
            };
        }

        $fechar();

        return $html;
    }

    private function lista(DOMElement $lista, string $tipo, int $nivel): string
    {
        if ($nivel > self::MAX_PROFUNDIDADE) {
            return '<p>'.$this->texto($lista->textContent).'</p>';
        }

        $itens = '';

        foreach ($lista->childNodes as $filho) {
            if ($filho instanceof DOMText && trim($filho->data) === '') {
                continue;
            }

            $texto = $dentro = '';

            // Alguns navegadores põem a lista interior fora do <li>.
            $eLista = $filho instanceof DOMElement && in_array(strtolower($filho->tagName), ['ul', 'ol'], true);

            foreach ($eLista || ! $filho instanceof DOMElement ? [$filho] : iterator_to_array($filho->childNodes) as $parte) {
                $nome = $parte instanceof DOMElement ? strtolower($parte->tagName) : null;
                in_array($nome, ['ul', 'ol'], true)
                    ? $dentro .= $this->lista($parte, $nome, $nivel + 1)
                    : $texto .= $this->linha($parte, $nivel + 1);
            }

            if (trim($texto) !== '' || $dentro !== '') {
                $itens .= '<li>'.trim($texto).$dentro.'</li>';
            }
        }

        return $itens === '' ? '' : "<$tipo>$itens</$tipo>";
    }

    private function linhas(DOMNode $no, int $nivel): string
    {
        if ($nivel > self::MAX_PROFUNDIDADE) {
            return $this->texto($no->textContent);
        }

        $html = '';

        foreach ($no->childNodes as $filho) {
            $html .= $this->linha($filho, $nivel + 1);
        }

        return $html;
    }

    private function linha(DOMNode $no, int $nivel): string
    {
        if ($no instanceof DOMText) {
            return $this->texto($no->data);
        }

        if (! $no instanceof DOMElement) {
            return '';
        }

        $nome = strtolower($no->tagName);

        if (in_array($nome, self::IGNORAR, true)) {
            return '';
        }

        if ($nome === 'br') {
            return '<br>';
        }

        if ($nome === 'img') {
            return $this->imagem($no);
        }

        $dentro = $this->linhas($no, $nivel);

        if ($nome === 'a' && $dentro !== '' && ($destino = $this->ligacao($no->getAttribute('href')))) {
            return '<a href="'.$this->texto($destino).'"'.($destino[0] === '/' ? '' : ' target="_blank" rel="noopener noreferrer"').'>'.$dentro.'</a>';
        }

        if (isset(self::LINHA[$nome]) && $dentro !== '') {
            return '<'.self::LINHA[$nome].'>'.$dentro.'</'.self::LINHA[$nome].'>';
        }

        return $dentro.(in_array($nome, ['td', 'th'], true) ? ' ' : '');
    }

    private function imagem(DOMElement $imagem): string
    {
        $origem = trim($imagem->getAttribute('src'));
        $nome = null;

        if (preg_match('/^imagem:('.self::NOME_IMAGEM.')$/', $origem, $m)) {
            $nome = $m[1];
        } elseif ($this->subsecaoId && preg_match('~/subsecoes/'.$this->subsecaoId.'/imagens/('.self::NOME_IMAGEM.')$~', $origem, $m)) {
            $nome = $m[1];
        } elseif (str_starts_with($origem, 'data:image/')) {
            [$extensao, $dados] = $this->lerImagem($origem);

            if ($this->modo === 'editar') {
                $origem = 'data:image/'.($extensao === 'png' ? 'png' : 'jpeg').';base64,'.base64_encode($dados);
            } elseif ($this->modo === 'guardar') {
                $nome = Str::uuid().'.'.$extensao;
                $this->imagens[$nome] = $dados;
            } else {
                return '';
            }
        } else {
            // Imagens de outros sites não são aceites.
            return '';
        }

        if ($nome) {
            $origem = $this->modo === 'guardar' ? 'imagem:'.$nome : route('subsecoes.imagem', [$this->subsecaoId, $nome], false);
        }

        return '<img src="'.$this->texto($origem).'" alt="'.$this->texto(Str::limit(trim($imagem->getAttribute('alt')), 250, '')).'">';
    }

    private function lerImagem(string $origem): array
    {
        $dados = base64_decode(Str::after($origem, ','), true);
        $info = $dados ? @getimagesizefromstring($dados) : false;
        $extensao = [IMAGETYPE_PNG => 'png', IMAGETYPE_JPEG => 'jpg'][$info[2] ?? 0] ?? null;

        if (! $extensao || strlen($dados) > self::MAX_BYTES_IMAGEM) {
            // No formulário devolvido a imagem inválida é retirada; ao guardar é um erro.
            throw new InvalidArgumentException('Só são aceites imagens PNG ou JPG, até 5 MB cada.');
        }

        if (count($this->imagens) >= self::MAX_IMAGENS) {
            throw new InvalidArgumentException('Podes acrescentar até '.self::MAX_IMAGENS.' imagens de cada vez.');
        }

        return [$extensao, $dados];
    }

    private function ligacao(string $destino): ?string
    {
        $destino = preg_replace('/[\x00-\x20\x7F]+/', '', $destino);

        return preg_match('~^(https?://[^/]|mailto:[^/]|tel:[0-9+]|/(?![/\\\\]))~i', $destino) ? $destino : null;
    }

    private function temBlocos(DOMNode $no): bool
    {
        if (! $no instanceof DOMElement) {
            return false;
        }

        foreach ($no->getElementsByTagName('*') as $filho) {
            if (isset(self::BLOCOS[strtolower($filho->tagName)])) {
                return true;
            }
        }

        return false;
    }

    private function texto(string $texto): string
    {
        return htmlspecialchars($texto, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }
}
