<?php

namespace ImgSrc\Laravel;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use ImgSrc\Laravel\View\Components\Img;

class ImgSrcServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/imgsrc-client.php', 'imgsrc-client');

        $this->app->singleton(ImgSrcManager::class, function ($app) {
            return new ImgSrcManager($app['config']->get('imgsrc-client', []));
        });
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'imgsrc');

        Blade::component('imgsrc-img', Img::class);

        $this->publishes([
            __DIR__.'/../config/imgsrc-client.php' => config_path('imgsrc-client.php'),
        ], 'imgsrc-config');
    }
}
