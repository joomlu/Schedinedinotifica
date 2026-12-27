<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        Event::listen(\Illuminate\Auth\Events\Logout::class, function ($event) {
            if ($event->user) {
                \Illuminate\Support\Facades\Cache::put('access:utente:'.$event->user->id, \Illuminate\Support\Str::random(64), now()->addDay());
            }
            if (request()->hasSession()) {
                \Illuminate\Support\Facades\Cache::forget(\App\Services\AccessSessioni::chiaveSessione(request()->session()->getId()));
            }
        });
        Event::listen(\Illuminate\Auth\Events\Login::class, function ($event) {
            if (request()->hasSession()) {
                request()->session()->put('password_hash_'.$event->guard, $event->user->getAuthPassword());
            }
        });
    }
}
