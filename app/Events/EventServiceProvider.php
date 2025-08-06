<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Login::class => [
            \App\Listeners\LogUserLogin::class,
        ],
        Logout::class => [
            \App\Listeners\LogUserLogout::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
