<?php

namespace App\Http\Controllers;

use App\Support\PushNotifications;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PushController extends Controller
{
    public function key(): JsonResponse
    {
        abort_unless(PushNotifications::available(), 503);

        return $this->fresh(['cle' => PushNotifications::publicKey()]);
    }

    public function latest(): JsonResponse
    {
        abort_unless(PushNotifications::available(), 503);
        $message = PushNotifications::message();

        return $this->fresh($message ? collect($message)->only(['id', 'title', 'body', 'url'])->all() : (object) []);
    }

    public function subscribe(Request $request): JsonResponse
    {
        abort_unless(PushNotifications::available(), 503);
        PushNotifications::subscribe($this->endpoint($request));

        return $this->fresh(['ok' => true]);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        abort_unless(PushNotifications::available(), 503);
        PushNotifications::unsubscribe($this->endpoint($request));

        return $this->fresh(['ok' => true]);
    }

    private function endpoint(Request $request): string
    {
        $endpoint = $request->input('endpoint');
        abort_unless(is_string($endpoint) && PushNotifications::validEndpoint($endpoint), 422);

        return $endpoint;
    }

    private function fresh(array|object $data): JsonResponse
    {
        return response()->json($data)->header('Cache-Control', 'no-store');
    }
}
