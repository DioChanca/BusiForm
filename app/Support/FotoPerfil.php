<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class FotoPerfil
{
    private const LADO = 320;

    /** Recorta ao centro, reduz para 320x320 e guarda em JPEG. */
    public static function guardar(UploadedFile $ficheiro): string
    {
        $origem = @imagecreatefromstring($ficheiro->getContent());

        if (! $origem) {
            throw ValidationException::withMessages(['foto' => 'Não foi possível ler a imagem.']);
        }

        $lado = min(imagesx($origem), imagesy($origem));
        $foto = imagecreatetruecolor(self::LADO, self::LADO);
        imagefill($foto, 0, 0, imagecolorallocate($foto, 255, 255, 255));
        imagecopyresampled($foto, $origem, 0, 0, intdiv(imagesx($origem) - $lado, 2), intdiv(imagesy($origem) - $lado, 2), self::LADO, self::LADO, $lado, $lado);

        ob_start();
        imagejpeg($foto, null, 85);
        $caminho = 'perfis/'.Str::random(40).'.jpg';
        Storage::disk('local')->put($caminho, ob_get_clean());

        return $caminho;
    }
}
