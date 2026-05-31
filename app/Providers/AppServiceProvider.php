<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URl;

class AppServiceProvider extends ServiceProvider
{

    public function boot(): void
    {
        URL::forceScheme('https');
        URL::forceRootUrl(config('app.url'));
    }
}
