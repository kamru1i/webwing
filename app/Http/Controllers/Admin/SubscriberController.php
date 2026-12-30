<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubscriberController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = NewsletterSubscriber::query()->latest('subscribed_at');

        if ($search !== '') {
            $escaped = addcslashes(mb_strtolower($search), '%_\\');
            $like = "%{$escaped}%";
            $query->where(function ($q) use ($like): void {
                $q->whereRaw('LOWER(email) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(source_page, \'\')) LIKE ?', [$like]);
            });
        }

        return view('admin.subscribers.index', [
            'subscribers' => $query->paginate(20)->withQueryString(),
            'search' => $search,
            'totalCount' => NewsletterSubscriber::query()->count(),
        ]);
    }

    public function export(): StreamedResponse
    {
        $filename = 'webwing-subscribers-'.date('Y-m-d').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Email', 'Source Page', 'Subscribed At']);

            NewsletterSubscriber::query()
                ->orderBy('id')
                ->chunk(200, function ($subscribers) use ($handle): void {
                    foreach ($subscribers as $subscriber) {
                        fputcsv($handle, [
                            $subscriber->id,
                            $this->safeCsvCell($subscriber->email),
                            $this->safeCsvCell($subscriber->source_page ?? ''),
                            $subscriber->subscribed_at?->toIso8601String() ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $email = $subscriber->email;
        $subscriber->delete();

        return back()->with('status', "Removed subscriber {$email}.");
    }

    private function safeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
