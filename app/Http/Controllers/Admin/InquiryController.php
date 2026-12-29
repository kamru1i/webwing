<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public const STATUSES = ['new', 'in_review', 'replied', 'archived'];

    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $query = ContactMessage::query()->latest();

        if (in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        } else {
            $status = 'all';
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $like = "%{$search}%";
                $q->where('reference_code', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('service_interest', 'like', $like)
                    ->orWhere('company', 'like', $like);
            });
        }

        $counts = [
            'all' => ContactMessage::query()->count(),
            'new' => ContactMessage::query()->where('status', 'new')->count(),
            'in_review' => ContactMessage::query()->where('status', 'in_review')->count(),
            'replied' => ContactMessage::query()->where('status', 'replied')->count(),
            'archived' => ContactMessage::query()->where('status', 'archived')->count(),
        ];

        return view('admin.inquiries.index', [
            'inquiries' => $query->paginate(15)->withQueryString(),
            'activeStatus' => $status,
            'search' => $search,
            'counts' => $counts,
            'statuses' => self::STATUSES,
        ]);
    }

    public function show(ContactMessage $inquiry): View
    {
        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'statuses' => self::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, ContactMessage $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
        ]);

        $inquiry->update(['status' => $validated['status']]);

        return back()->with('status', "Inquiry {$inquiry->reference_code} marked as ".str_replace('_', ' ', $validated['status']).'.');
    }

    public function destroy(ContactMessage $inquiry): RedirectResponse
    {
        $ref = $inquiry->reference_code;
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')
            ->with('status', "Inquiry {$ref} deleted.");
    }
}
