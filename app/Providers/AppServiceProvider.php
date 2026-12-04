<?php

namespace App\Providers;

use Illuminate\Foundation\Http\Events\RequestHandled;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(RequestHandled::class, function (RequestHandled $event) {
            $method = $event->request->method();
            $path = '/' . ltrim($event->request->path(), '/');
            $status = $event->response->getStatusCode();

            if ($path !== '/favicon.ico') {
                error_log(sprintf('[%s] %s %s -> HTTP %d', date('Y-m-d H:i:s'), $method, $path, $status));
            }
        });
    }
}