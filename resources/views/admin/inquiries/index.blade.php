@extends('admin.layouts.app')

@section('title', 'Inquiries')
@section('heading', 'Inquiries Inbox')

@section('content')
  <div class="ww-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="d-flex flex-wrap gap-2">
        @foreach (['all' => 'All', 'new' => 'New', 'in_review' => 'In Review', 'replied' => 'Replied', 'archived' => 'Archived'] as $key => $label)
          <a
            href="{{ route('admin.inquiries.index', array_filter(['status' => $key === 'all' ? null : $key, 'q' => $search !== '' ? $search : null])) }}"
            class="btn btn-sm {{ $activeStatus === $key ? 'btn-dark' : 'btn-outline-secondary' }} rounded-pill px-3"
          >
            {{ $label }} <span class="opacity-75 ms-1">({{ $counts[$key] ?? 0 }})</span>
          </a>
        @endforeach
      </div>

      <form method="GET" action="{{ route('admin.inquiries.index') }}" class="d-flex gap-2">
        @if ($activeStatus !== 'all')
          <input type="hidden" name="status" value="{{ $activeStatus }}" />
        @endif
        <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search ref, name, email..." style="min-width: 220px;" />
        <button type="submit" class="ww-btn-dark py-1 px-3">Search</button>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table ww-table align-middle mb-0">
        <thead>
          <tr>
            <th>Reference</th>
            <th>Client</th>
            <th>Service / Budget</th>
            <th>Status</th>
            <th>Received</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($inquiries as $inquiry)
            <tr>
              <td class="fw-semibold">
                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="text-dark text-decoration-none">{{ $inquiry->reference_code }}</a>
              </td>
              <td>
                <div class="fw-semibold">{{ $inquiry->name }}</div>
                <div class="small text-muted">{{ $inquiry->email }}</div>
                @if ($inquiry->company)
                  <div class="small text-muted">{{ $inquiry->company }}</div>
                @endif
              </td>
              <td>
                <div>{{ $inquiry->service_interest ?: '—' }}</div>
                <div class="small text-muted">{{ $inquiry->budget ?: 'Not specified' }}</div>
              </td>
              <td>
                <span class="ww-status-pill ww-status-{{ $inquiry->status }}">
                  {{ str_replace('_', ' ', $inquiry->status) }}
                </span>
              </td>
              <td class="small text-muted">{{ $inquiry->created_at?->format('M j, Y H:i') }}</td>
              <td class="text-end text-nowrap">
                <a href="{{ route('admin.inquiries.show', $inquiry) }}" class="ww-btn-outline py-1 px-2">View</a>
                <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this inquiry?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-5">No inquiries match the current filter.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $inquiries->links('pagination::bootstrap-5') }}
    </div>
  </div>
@endsection
