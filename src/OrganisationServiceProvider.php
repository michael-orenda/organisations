<?php 

namespace Rminchrist\Organisations;

use Illuminate\Support\ServiceProvider;

class OrganisationServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/organisations.php' => config_path('organisations.php'),
        ], 'config');

        $this->mergeConfigFrom(
            __DIR__.'/../config/organisations.php', 'organisations'
        );

        $this->mapApiRoutes();
        // $this->mapWebRoutes();

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'organisations');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'organisations');

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }

    protected function mapApiRoutes()
    {
        \Illuminate\Support\Facades\Route::prefix('api')
            ->middleware(config('organisations.api_middleware'))
            ->group(__DIR__.'/../routes/api.php');
    }

/*     protected function mapWebRoutes()
    {
        \Illuminate\Support\Facades\Route::middleware(config('organisations.web_middleware'))
            ->group(__DIR__.'/../routes/web.php');
    } */
}
