<?php

namespace App\Providers;

<<<<<<< HEAD
=======
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
<<<<<<< HEAD
        //
=======
        // En desarrollo, un N+1 lanza una excepción
        Model::preventLazyLoading(! app()->isProduction());
        Paginator::defaultView('pagination::bootstrap-4');
>>>>>>> e919779406a5a17c37eaa36c1a8331a77dc2bee8
    }
}
