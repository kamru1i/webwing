<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(StoreNewsletterRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();
        $email = mb_strtolower(trim($validated['email']));

        $existing = NewsletterSubscriber::query()->where('email', $email)->first();

        if ($existing !== null) {
            $message = 'You are already subscribed to our updates. Thank you!';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'ok' => true,
                    'already_subscribed' => true,
                    'message' => $message,
                ], 200);
            }

            return back()->with('newsletter_success', $message);
        }

        NewsletterSubscriber::query()->create([
            'email' => $email,
            'source_page' => $validated['source_page'] ?? 'unknown',
            'ip_address' => $request->ip(),
            'subscribed_at' => now(),
        ]);

        $message = 'Subscribed! Thanks for joining the Web Wing newsletter.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'already_subscribed' => false,
                'message' => $message,
            ], 201);
        }

        return back()->with('newsletter_success', $message);
    }
}
