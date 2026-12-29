<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\NewsletterSubscriber;
use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'inquiries_total' => ContactMessage::query()->count(),
            'inquiries_new' => ContactMessage::query()->where('status', 'new')->count(),
            'subscribers_total' => NewsletterSubscriber::query()->count(),
            'projects_total' => Project::query()->count(),
            'services_total' => Service::query()->count(),
            'faqs_total' => Faq::query()->count(),
        ];

        $recentInquiries = ContactMessage::query()
            ->latest()
            ->take(5)
            ->get();

        $recentSubscribers = NewsletterSubscriber::query()
            ->latest('subscribed_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentInquiries' => $recentInquiries,
            'recentSubscribers' => $recentSubscribers,
        ]);
    }
}
