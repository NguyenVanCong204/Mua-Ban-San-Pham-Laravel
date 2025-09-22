<?php

namespace App\Providers;

use App\Models\Admin\Brands;
use App\Models\Admin\Categorys;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $view->with('categorys', Categorys::all());
            $view->with('brands', Brands::all());
        });
    }
}
