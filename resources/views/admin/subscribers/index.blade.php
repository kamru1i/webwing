@extends('admin.layouts.app')

@section('title', 'Subscribers')
@section('heading', 'Newsletter Subscribers')

@section('topbar_actions')
  <a href="{{ route('admin.subscribers.export') }}" class="ww-btn-dark">
    <i class="fa-solid fa-file-csv"></i> Export CSV ({{ $totalCount }})
  </a>
@endsection

@section('content')
  <div class="ww-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
      <div class="text-muted small">
        Total subscribers: <strong class="text-dark">{{ $totalCount }}</strong>
      </div>
      <form method="GET" action="{{ route('admin.subscribers.index') }}" class="d-flex gap-2">
        <input type="search" name="q" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search email or source..." style="min-width: 240px;" />
        <button type="submit" class="ww-btn-dark py-1 px-3">Search</button>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table ww-table align-middle mb-0">
        <thead>
          <tr>
            <th>#</th>
            <th>Email</th>
            <th>Source Page</th>
            <th>Subscribed At</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($subscribers as $subscriber)
            <tr>
              <td class="text-muted small">{{ $subscriber->id }}</td>
              <td class="fw-medium">{{ $subscriber->email }}</td>
              <td><span class="badge bg-light text-dark border">{{ $subscriber->source_page ?: 'site' }}</span></td>
              <td class="small text-muted">{{ $subscriber->subscribed_at?->format('M j, Y H:i') }}</td>
              <td class="text-end">
                <form action="{{ route('admin.subscribers.destroy', $subscriber) }}" method="POST" class="d-inline" onsubmit="return confirm('Remove this subscriber?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-5">No newsletter subscribers found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $subscribers->links('pagination::bootstrap-5') }}
    </div>
  </div>
@endsection
