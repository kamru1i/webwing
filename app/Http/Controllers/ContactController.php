<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::query()->ordered()->get(['title', 'slug']);
        $selectedServiceSlug = trim((string) $request->query('service', ''));

        $selectedService = $services->firstWhere('slug', $selectedServiceSlug)?->title ?? '';

        $budgetRanges = [
            'Under $1,000',
            '$1,000 – $5,000',
            '$5,000 – $15,000',
            '$15,000+',
            'Not sure yet',
        ];

        return view('pages.contact', [
            'services' => $services,
            'selectedService' => $selectedService,
            'budgetRanges' => $budgetRanges,
        ]);
    }

    public function store(StoreContactMessageRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $contactMessage = ContactMessage::query()->create([
            'reference_code' => ContactMessage::generateReferenceCode(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'company' => $validated['company'] ?? null,
            'service_interest' => $validated['service_interest'] ?? null,
            'budget' => $validated['budget'] ?? null,
            'message' => $validated['message'],
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        $mailer = (string) config('mail.default');
        if (! in_array($mailer, ['log', 'array'], true)) {
            try {
                Mail::to(config('webwing.email'))->send(new ContactMessageReceived($contactMessage));
            } catch (Throwable $e) {
                Log::warning('Failed to send contact inquiry notification email.', [
                    'reference_code' => $contactMessage->reference_code,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $message = "Thank you! Your inquiry has been received. Reference ID: {$contactMessage->reference_code}.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'reference_code' => $contactMessage->reference_code,
                'message' => $message,
            ], 201);
        }

        return back()->with('contact_success', $message);
    }
}
