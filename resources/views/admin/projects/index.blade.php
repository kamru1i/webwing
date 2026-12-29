@extends('admin.layouts.app')

@section('title', 'Case Studies')
@section('heading', 'Case Studies Management')

@section('topbar_actions')
  <a href="{{ route('admin.projects.create') }}" class="ww-btn-dark">
    <i class="fa-solid fa-plus"></i> Add Case Study
  </a>
@endsection

@section('content')
  <div class="ww-card p-4">
    <div class="table-responsive">
      <table class="table ww-table align-middle mb-0">
        <thead>
          <tr>
            <th>Order</th>
            <th>Project</th>
            <th>Category / Client</th>
            <th>Year</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($projects as $project)
            <tr>
              <td class="text-muted">{{ $project->display_order }}</td>
              <td>
                <div class="d-flex align-items-center gap-3">
                  <img src="{{ asset($project->cover_image) }}" alt="{{ $project->title }}" style="width: 56px; height: 38px; object-fit: cover; border-radius: 6px;" />
                  <div>
                    <div class="fw-semibold">{{ $project->title }}</div>
                    <div class="small text-muted"><code>{{ $project->slug }}</code></div>
                  </div>
                </div>
              </td>
              <td>
                <div>{{ $project->category }}</div>
                <div class="small text-muted">{{ $project->client_name }}</div>
              </td>
              <td>{{ $project->project_year }}</td>
              <td>
                @if ($project->is_published)
                  <span class="ww-status-pill ww-status-replied">Published</span>
                @else
                  <span class="ww-status-pill ww-status-archived">Draft</span>
                @endif
              </td>
              <td class="text-end text-nowrap">
                @if ($project->is_published)
                  <a href="{{ route('projects.show', $project->slug) }}" target="_blank" rel="noopener noreferrer" class="ww-btn-outline py-1 px-2">View</a>
                @endif
                <a href="{{ route('admin.projects.edit', $project) }}" class="ww-btn-outline py-1 px-2 ms-1">Edit</a>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this case study?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger ms-1">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-5">No case studies found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
