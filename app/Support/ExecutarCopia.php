<?php

namespace App\Support;

use App\Models\CopiaSeguranca;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Throwable;

/** Copia a base de dados, os ficheiros privados e o .env para storage/app/copias. */
final class ExecutarCopia
{
    public static function executar(string $tipo, ?int $criadaPor = null): CopiaSeguranca
    {
        set_time_limit(0);

        $copia = CopiaSeguranca::create(['criada_por' => $criadaPor, 'tipo' => $tipo, 'estado' => 'em_curso', 'iniciada_em' => now()]);
        $nome = now('Europe/Lisbon')->format('Ymd_His').'_'.$copia->id;
        $pasta = storage_path('app/copias/'.$nome);

        try {
            File::ensureDirectoryExists($pasta);
            self::exportarBaseDados($pasta.'/base-dados.sql');

            $privados = storage_path('app/private');
            if (is_dir($privados) && ! File::copyDirectory($privados, $pasta.'/ficheiros')) {
                throw new RuntimeException('Não foi possível copiar os ficheiros.');
            }

            if (is_file(base_path('.env')) && ! File::copy(base_path('.env'), $pasta.'/.env')) {
                throw new RuntimeException('Não foi possível copiar o ficheiro .env.');
            }

            $copia->update([
                'estado' => 'concluida',
                'caminho' => 'copias/'.$nome,
                'tamanho_bytes' => collect(File::allFiles($pasta, true))->sum(fn ($f) => $f->getSize()),
                'concluida_em' => now(),
            ]);
        } catch (Throwable $erro) {
            report($erro);
            File::deleteDirectory($pasta);
            $copia->update(['estado' => 'falhou', 'mensagem' => Str::limit($erro->getMessage(), 500), 'concluida_em' => now()]);
        }

        return $copia;
    }

    private static function exportarBaseDados(string $destino): void
    {
        $ligacao = DB::connection();

        if ($ligacao->getDriverName() !== 'mysql') {
            throw new RuntimeException('As cópias de segurança só estão disponíveis com MySQL.');
        }

        $pastaMysql = $ligacao->selectOne('select @@basedir as pasta')->pasta;
        $programa = (new ExecutableFinder)->find('mysqldump', null, [rtrim($pastaMysql, '\\/').DIRECTORY_SEPARATOR.'bin']);

        if (! $programa) {
            throw new RuntimeException('O programa mysqldump não foi encontrado no servidor.');
        }

        // A palavra-passe segue pelo ambiente, para não ficar visível na lista de processos.
        $resultado = Process::timeout(3600)
            ->env(['MYSQL_PWD' => (string) $ligacao->getConfig('password')])
            ->run([
                $programa,
                '--host='.$ligacao->getConfig('host'),
                '--port='.$ligacao->getConfig('port'),
                '--user='.$ligacao->getConfig('username'),
                '--single-transaction', '--no-tablespaces', '--default-character-set=utf8mb4',
                '--result-file='.$destino,
                $ligacao->getDatabaseName(),
            ]);

        if ($resultado->failed() || ! is_file($destino) || filesize($destino) === 0) {
            throw new RuntimeException('Falha ao exportar a base de dados: '.trim($resultado->errorOutput()));
        }
    }
}
