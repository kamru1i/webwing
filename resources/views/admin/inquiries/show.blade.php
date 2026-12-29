@extends('admin.layouts.app')

@section('title', 'Inquiry '.$inquiry->reference_code)
@section('heading', 'Inquiry '.$inquiry->reference_code)

@section('topbar_actions')
  <a href="{{ route('admin.inquiries.index') }}" class="ww-btn-outline">← Back to Inbox</a>
@endsection

@section('content')
  <div class="row g-4">
    <div class="col-xl-8">
      <div class="ww-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 mb-4 border-bottom">
          <div>
            <h2 class="h5 fw-bold mb-1">{{ $inquiry->name }}</h2>
            <p class="text-muted small mb-0">
              <a href="mailto:{{ $inquiry->email }}" class="text-dark">{{ $inquiry->email }}</a>
              @if ($inquiry->phone)
                · {{ $inquiry->phone }}
              @endif
              @if ($inquiry->company)
                · {{ $inquiry->company }}
              @endif
            </p>
          </div>
          <span class="ww-status-pill ww-status-{{ $inquiry->status }}">
            {{ str_replace('_', ' ', $inquiry->status) }}
          </span>
        </div>

        <h3 class="h6 text-uppercase text-muted small fw-bold mb-2">Project Message</h3>
        <div class="p-3 rounded-3 bg-light" style="white-space: pre-line; line-height: 1.7;">{{ $inquiry->message }}</div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="ww-card p-4 mb-4">
        <h3 class="h6 fw-bold mb-3">Update Status</h3>
        <form action="{{ route('admin.inquiries.status', $inquiry) }}" method="POST">
          @csrf
          @method('PATCH')
          <div class="mb-3">
            <label for="status" class="form-label small text-muted">Workflow Stage</label>
            <select id="status" name="status" class="form-select">
              @foreach ($statuses as $statusOption)
                <option value="{{ $statusOption }}" @selected($inquiry->status === $statusOption)>
                  {{ ucfirst(str_replace('_', ' ', $statusOption)) }}
                </option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="ww-btn-dark w-100 justify-content-center">Save Status</button>
        </form>
      </div>

      <div class="ww-card p-4">
        <h3 class="h6 fw-bold mb-3">Metadata</h3>
        <dl class="row small mb-3">
          <dt class="col-5 text-muted">Reference</dt>
          <dd class="col-7 fw-semibold">{{ $inquiry->reference_code }}</dd>
          <dt class="col-5 text-muted">Service</dt>
          <dd class="col-7">{{ $inquiry->service_interest ?: 'Not specified' }}</dd>
          <dt class="col-5 text-muted">Budget</dt>
          <dd class="col-7">{{ $inquiry->budget ?: 'Not specified' }}</dd>
          <dt class="col-5 text-muted">Received</dt>
          <dd class="col-7">{{ $inquiry->created_at?->format('M j, Y H:i') }}</dd>
          <dt class="col-5 text-muted">Updated</dt>
          <dd class="col-7">{{ $inquiry->updated_at?->diffForHumans() }}</dd>
        </dl>

        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Permanently delete this inquiry?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete Inquiry</button>
        </form>
      </div>
    </div>
  </div>
@endsection
