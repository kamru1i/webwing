@extends('admin.layouts.app')

@section('title', 'FAQs')
@section('heading', 'FAQs Management')

@section('topbar_actions')
  <a href="{{ route('admin.faqs.create') }}" class="ww-btn-dark">
    <i class="fa-solid fa-plus"></i> Add FAQ
  </a>
@endsection

@section('content')
  <div class="ww-card p-4">
    <div class="table-responsive">
      <table class="table ww-table align-middle mb-0">
        <thead>
          <tr>
            <th>Order</th>
            <th>Question</th>
            <th>Category</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($faqs as $faq)
            <tr>
              <td class="text-muted">{{ $faq->display_order }}</td>
              <td>
                <div class="fw-semibold">{{ $faq->question }}</div>
                <div class="small text-muted text-truncate" style="max-width: 460px;">{{ $faq->answer }}</div>
              </td>
              <td><span class="badge bg-light text-dark border">{{ $faq->category }}</span></td>
              <td>
                @if ($faq->is_published)
                  <span class="ww-status-pill ww-status-replied">Published</span>
                @else
                  <span class="ww-status-pill ww-status-archived">Hidden</span>
                @endif
              </td>
              <td class="text-end text-nowrap">
                <a href="{{ route('admin.faqs.edit', $faq) }}" class="ww-btn-outline py-1 px-2">Edit</a>
                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this FAQ?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-5">No FAQs found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
