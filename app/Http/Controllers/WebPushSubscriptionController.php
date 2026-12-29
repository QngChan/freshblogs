<?php

namespace App\Http\Controllers;

use App\Models\WebPushSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WebPushSubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'url:https', 'max:500'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'content_encoding' => ['nullable', 'string', 'max:40'],
        ]);

        $contentEncoding = $validated['content_encoding'] ?? 'aes128gcm';
        $subscriptionPayload = [
            'endpoint' => $validated['endpoint'],
            'keys' => $validated['keys'],
            'contentEncoding' => $contentEncoding,
        ];

        $subscription = WebPushSubscription::query()->updateOrCreate(
            ['user_id' => $request->user()->id, 'endpoint_hash' => hash('sha256', $validated['endpoint'])],
            [
                'endpoint' => $validated['endpoint'],
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'endpoint_hash' => hash('sha256', $validated['endpoint']),
                'content_encoding' => $contentEncoding,
                'subscription' => $subscriptionPayload,
            ],
        );

        return response()->json(['subscribed' => true, 'id' => $subscription->id]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate(['endpoint' => ['required', 'string', 'max:500']]);
        WebPushSubscription::query()
            ->where('user_id', $request->user()->id)
            ->where('endpoint_hash', hash('sha256', $request->string('endpoint')->toString()))
            ->delete();

        return response()->json(['subscribed' => false]);
    }
}
