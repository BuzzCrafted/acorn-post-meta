<?php

namespace BuzzCrafted\AcornPostMeta;

use Illuminate\Support\ServiceProvider;

class AcornPostMetaServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('BuzzCrafted\AcornPostMeta', fn () => AcornPostMeta::make($this->app));

        $this->mergeConfigFrom(
            __DIR__.'/../config/post-meta.php',
            'post-meta'
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/post-meta.php' => $this->app->configPath('post-meta.php'),
        ], 'config');

        /**
         * Register post types and taxonomies on WordPress init.
         */
        add_action('init', function (): void {
            $this->app->make('BuzzCrafted\AcornPostMeta');
        }, 100);
    }
}
