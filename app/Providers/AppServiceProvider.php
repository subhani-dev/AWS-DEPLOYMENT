<?php

namespace App\Providers;

use App\Events\PostPublished;
use App\Listeners\LogPostPublishedListener;
use App\Listeners\NotifyAdminListener;
use Illuminate\Support\Facades\Event;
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
        // Event::listen(PostPublished::class, NotifyAdminListener::class);
        // Event::listen(PostPublished::class, LogPostPublishedListener::class);
    }
}
