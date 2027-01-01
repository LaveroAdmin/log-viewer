<?php

namespace LaveroAdmin\Admin\LogViewer;

use Illuminate\Support\ServiceProvider;

class LogViewerServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the Log Viewer extension services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'lavero-admin-logs');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'lavero-admin-logs');

        $this->registerPublishing();

        LogViewer::boot();
    }

    /**
     * Register publishable resources for safe customization.
     *
     * @return void
     */
    protected function registerPublishing(): void
    {
        $langPath = function_exists('lang_path')
            ? lang_path('vendor/lavero-admin-logs')
            : resource_path('lang/vendor/lavero-admin-logs');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/lavero-admin-logs'),
        ], 'lavero-admin-log-viewer-views');

        $this->publishes([
            __DIR__.'/../resources/lang' => $langPath,
        ], 'lavero-admin-log-viewer-lang');
    }
}
