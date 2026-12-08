<?php

namespace App\Providers;

use App\Chatbot\Chatbot;
use App\View\InlinePartials;
use Roots\Acorn\Sage\SageServiceProvider;

class ThemeServiceProvider extends SageServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        parent::register();
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        InlinePartials::register();
        Chatbot::register();
    }
}
