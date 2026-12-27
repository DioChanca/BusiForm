<?php

namespace App\Providers;

use App\Models\Configuracao;
use App\Support\Navegacao;
use Carbon\CarbonImmutable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // As datas são guardadas em UTC e apresentadas na hora de Lisboa.
        $formato = function (string $formato = 'd/m/Y H:i') {
            return $this->copy()->setTimezone('Europe/Lisbon')->format($formato);
        };
        Carbon::macro('emLisboa', $formato);
        CarbonImmutable::macro('emLisboa', $formato);

        Blade::directive('rotulo', fn ($valor) => "<?php echo e(\\App\\Support\\Rotulo::de($valor)); ?>");

        View::composer(['layouts.app', 'layouts.guest'], fn ($view) => $view->with('site', Configuracao::site()));
        View::composer('layouts.app', fn ($view) => $view->with(Navegacao::para(auth()->user())));
    }
}
