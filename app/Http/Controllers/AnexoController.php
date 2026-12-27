<?php

namespace App\Http\Controllers;

use App\Models\Anexo;
use Illuminate\Support\Facades\Storage;

class AnexoController extends Controller
{
    public function show(Anexo $anexo)
    {
        $this->authorize('verConversa', $anexo->ticket);
        abort_unless(Storage::disk($anexo->disco)->exists($anexo->caminho), 404);

        return response()->file(Storage::disk($anexo->disco)->path($anexo->caminho), [
            'Content-Type' => $anexo->mime_type,
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
