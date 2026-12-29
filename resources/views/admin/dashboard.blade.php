@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard Overview')

@section('topbar_actions')
  <a href="{{ route('projects.index') }}" target="_blank" rel="noopener noreferrer" class="ww-btn-outline">
    <i class="fa-solid fa-briefcase"></i> Live Work
  </a>
  <a href="{{ route('contact.index') }}" target="_blank" rel="noopener noreferrer" class="ww-btn-dark">
    <i class="fa-solid fa-plus"></i> Test Inquiry Form
  </a>
@endsection

@section('content')
  <div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
      <div class="ww-card ww-stat-card">
        <div class="ww-stat-label">
          <span>Total Inquiries</span>
          <i class="fa-solid fa-inbox"></i>
        </div>
        <div class="ww-stat-value">{{ $stats['inquiries_total'] }}</div>
        <div class="ww-stat-sub">{{ $stats['inquiries_new'] }} awaiting review</div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="ww-card ww-stat-card">
        <div class="ww-stat-label">
          <span>Subscribers</span>
          <i class="fa-solid fa-envelope-open-text"></i>
        </div>
        <div class="ww-stat-value">{{ $stats['subscribers_total'] }}</div>
        <div class="ww-stat-sub">Newsletter signups</div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="ww-card ww-stat-card">
        <div class="ww-stat-label">
          <span>Case Studies</span>
          <i class="fa-solid fa-briefcase"></i>
        </div>
        <div class="ww-stat-value">{{ $stats['projects_total'] }}</div>
        <div class="ww-stat-sub">Portfolio projects</div>
      </div>
    </div>
    <div class="col-md-6 col-xl-3">
      <div class="ww-card ww-stat-card">
        <div class="ww-stat-label">
          <span>Services / FAQs</span>
          <i class="fa-solid fa-layer-group"></i>
        </div>
        <div class="ww-stat-value">{{ $stats['services_total'] }} / {{ $stats['faqs_total'] }}</div>
        <div class="ww-stat-sub">Published CMS entries</div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-xl-8">
      <div class="ww-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h6 fw-bold mb-0">Recent Inquiries</h2>
          @if (Route::has('admin.inquiries.index'))
            <a href="{{ route('admin.inquiries.index') }}" class="small fw-semibold text-dark text-decoration-none">View all →</a>
          @endif
        </div>
        <div class="table-responsive">
          <table class="table ww-table mb-0">
            <thead>
              <tr>
                <th>Ref</th>
                <th>Client</th>
                <th>Service</th>
                <th>Status</th>
                <th class="text-end">Received</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($recentInquiries as $inquiry)
                <tr>
                  <td class="fw-semibold">
                    @if (Route::has('admin.inquiries.show'))
                      <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-dark text-decoration-none">{{ $inquiry->reference_code }}</a>
                    @else
                      {{ $inquiry->reference_code }}
                    @endif
                  </td>
                  <td>
                    <div class="fw-medium">{{ $inquiry->name }}</div>
                    <div class="small text-muted">{{ $inquiry->email }}</div>
                  </td>
                  <td>{{ $inquiry->service_interest ?: '—' }}</td>
                  <td>
                    <span class="ww-status-pill ww-status-{{ $inquiry->status }}">
                      {{ str_replace('_', ' ', $inquiry->status) }}
                    </span>
                  </td>
                  <td class="text-end text-muted small">{{ $inquiry->created_at?->diffForHumans() }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">No inquiries received yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="ww-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h2 class="h6 fw-bold mb-0">Latest Subscribers</h2>
          @if (Route::has('admin.subscribers.index'))
            <a href="{{ route('admin.subscribers.index') }}" class="small fw-semibold text-dark text-decoration-none">Manage →</a>
          @endif
        </div>
        <ul class="list-group list-group-flush">
          @forelse ($recentSubscribers as $subscriber)
            <li class="list-group-item px-0 d-flex justify-content-between align-items-center gap-2">
              <div class="text-truncate">
                <div class="small fw-medium text-truncate">{{ $subscriber->email }}</div>
                <div class="text-muted" style="font-size: 12px;">Source: {{ $subscriber->source_page ?: 'site' }}</div>
              </div>
              <span class="text-muted flex-shrink-0" style="font-size: 12px;">{{ $subscriber->subscribed_at?->diffForHumans() }}</span>
            </li>
          @empty
            <li class="list-group-item px-0 text-muted small py-4 text-center">No newsletter subscribers yet.</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>
@endsection
