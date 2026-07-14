<?php

namespace Modules\ASADispatch\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class ASADispatchServiceProvider extends ServiceProvider
{
    /**
     * Boot the application events.
     */
    public function boot()
    {
        $this->registerRoutes();
        $this->registerViews();
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }

    /**
     * Register the service provider.
     */
    public function register()
    {
        // Register middleware
        $router = $this->app['router'];
        $router->pushMiddlewareToGroup('web', \Modules\ASADispatch\Http\Middleware\SimbriefRedirectMiddleware::class);
    }

    /**
     * Register routes.
     */
    protected function registerRoutes()
    {
        Route::group([
            'as' => '',
            'middleware' => ['web', 'auth'],
            'namespace' => 'Modules\ASADispatch\Http\Controllers',
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/../Http/Routes/web.php');
        });
    }

    /**
     * Register views.
     */
    public function registerViews()
    {
        $viewPath = __DIR__ . '/../Resources/views';
        $this->loadViewsFrom($viewPath, 'asadispatch');
    }
}
