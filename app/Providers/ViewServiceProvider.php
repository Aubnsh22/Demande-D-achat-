<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;


class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
        View::composer('*',function($view){
            if(auth()->check()){
                $view->with([
                'CurrentUser' => auth()->user(),
                'UserName' => auth()->user()->prenom
            ]);
            }
        });
    }
    
}
