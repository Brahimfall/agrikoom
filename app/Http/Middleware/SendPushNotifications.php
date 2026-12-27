<?php

namespace App\Http\Middleware;

use App\Support\PushNotifications;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Envoie les notifications du jour une fois la page rendue : le visiteur n'attend pas. */
class SendPushNotifications
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if ($request->isMethod('GET') && $response->isSuccessful()) {
            PushNotifications::tick();
        }
    }
}
