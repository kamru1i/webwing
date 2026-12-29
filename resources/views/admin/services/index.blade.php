@extends('admin.layouts.app')

@section('title', 'Services')
@section('heading', 'Services Management')

@section('topbar_actions')
  <a href="{{ route('admin.services.create') }}" class="ww-btn-dark">
    <i class="fa-solid fa-plus"></i> Add Service
  </a>
@endsection

@section('content')
  <div class="ww-card p-4">
    <div class="table-responsive">
      <table class="table ww-table align-middle mb-0">
        <thead>
          <tr>
            <th>Order</th>
            <th>Service</th>
            <th>Slug</th>
            <th>Projects</th>
            <th>Featured</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($services as $service)
            <tr>
              <td class="text-muted">{{ $service->display_order }}</td>
              <td>
                <div class="fw-semibold">{{ $service->title }}</div>
                <div class="small text-muted">{{ $service->starting_scope ?: $service->subtitle }}</div>
              </td>
              <td><code>{{ $service->slug }}</code></td>
              <td>{{ $service->projects_count }}</td>
              <td>
                @if ($service->is_featured)
                  <span class="ww-status-pill ww-status-replied">Featured</span>
                @else
                  <span class="ww-status-pill ww-status-archived">Standard</span>
                @endif
              </td>
              <td class="text-end text-nowrap">
                <a href="{{ route('services.show', $service->slug) }}" target="_blank" rel="noopener noreferrer" class="ww-btn-outline py-1 px-2">View</a>
                <a href="{{ route('admin.services.edit', $service) }}" class="ww-btn-outline py-1 px-2 ms-1">Edit</a>
                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-5">No services found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
