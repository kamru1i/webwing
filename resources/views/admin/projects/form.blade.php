@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Case Study' : 'Add Case Study')
@section('heading', $isEdit ? 'Edit Case Study: '.$project->title : 'Add New Case Study')

@section('topbar_actions')
  <a href="{{ route('admin.projects.index') }}" class="ww-btn-outline">← Back to Case Studies</a>
@endsection

@section('content')
  @php
    $resultsValue = old('results_text', collect($project->results ?? [])->map(fn ($r) => ($r['value'] ?? '').' | '.($r['label'] ?? ''))->implode("\n"));
    $techValue = old('tech_stack_text', implode("\n", $project->tech_stack ?? []));
    $galleryValue = old('gallery_images_text', implode("\n", $project->gallery_images ?? []));
  @endphp

  <div class="ww-card p-4">
    <form action="{{ $isEdit ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST">
      @csrf
      @if ($isEdit)
        @method('PUT')
      @endif

      <div class="row g-3">
        <div class="col-md-6">
          <label for="title" class="form-label fw-semibold small">Project Title *</label>
          <input id="title" name="title" type="text" class="form-control" value="{{ old('title', $project->title) }}" required />
        </div>
        <div class="col-md-6">
          <label for="slug" class="form-label fw-semibold small">Slug (auto-generated if blank)</label>
          <input id="slug" name="slug" type="text" class="form-control" value="{{ old('slug', $project->slug) }}" />
        </div>
        <div class="col-md-4">
          <label for="category" class="form-label fw-semibold small">Category *</label>
          <input id="category" name="category" type="text" class="form-control" value="{{ old('category', $project->category) }}" placeholder="Web Development" required />
        </div>
        <div class="col-md-4">
          <label for="service_id" class="form-label fw-semibold small">Linked Service</label>
          <select id="service_id" name="service_id" class="form-select">
            <option value="">None</option>
            @foreach ($services as $service)
              <option value="{{ $service->id }}" @selected((string) old('service_id', $project->service_id) === (string) $service->id)>
                {{ $service->title }}
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2">
          <label for="project_year" class="form-label fw-semibold small">Year *</label>
          <input id="project_year" name="project_year" type="text" class="form-control" value="{{ old('project_year', $project->project_year) }}" required />
        </div>
        <div class="col-md-2">
          <label for="display_order" class="form-label fw-semibold small">Order</label>
          <input id="display_order" name="display_order" type="number" min="0" class="form-control" value="{{ old('display_order', $project->display_order) }}" />
        </div>
        <div class="col-md-6">
          <label for="client_name" class="form-label fw-semibold small">Client Name *</label>
          <input id="client_name" name="client_name" type="text" class="form-control" value="{{ old('client_name', $project->client_name) }}" required />
        </div>
        <div class="col-md-6">
          <label for="live_url" class="form-label fw-semibold small">Live Project URL (optional)</label>
          <input id="live_url" name="live_url" type="url" class="form-control" value="{{ old('live_url', $project->live_url) }}" placeholder="https://..." />
        </div>
        <div class="col-12">
          <label for="summary" class="form-label fw-semibold small">Short Summary *</label>
          <textarea id="summary" name="summary" rows="2" class="form-control" required>{{ old('summary', $project->summary) }}</textarea>
        </div>
        <div class="col-md-6">
          <label for="challenge" class="form-label fw-semibold small">The Challenge *</label>
          <textarea id="challenge" name="challenge" rows="4" class="form-control" required>{{ old('challenge', $project->challenge) }}</textarea>
        </div>
        <div class="col-md-6">
          <label for="solution" class="form-label fw-semibold small">The Solution *</label>
          <textarea id="solution" name="solution" rows="4" class="form-control" required>{{ old('solution', $project->solution) }}</textarea>
        </div>
        <div class="col-md-6">
          <label for="results_text" class="form-label fw-semibold small">Impact Metrics (one per line: <code>Value | Label</code>)</label>
          <textarea id="results_text" name="results_text" rows="4" class="form-control" placeholder="68% | Faster Monthly Reporting">{{ $resultsValue }}</textarea>
        </div>
        <div class="col-md-6">
          <label for="tech_stack_text" class="form-label fw-semibold small">Tech Stack (one per line)</label>
          <textarea id="tech_stack_text" name="tech_stack_text" rows="4" class="form-control">{{ $techValue }}</textarea>
        </div>
        <div class="col-md-6">
          <label for="cover_image" class="form-label fw-semibold small">Cover Image *</label>
          <select id="cover_image" name="cover_image" class="form-select">
            @foreach ($availableImages as $image)
              <option value="{{ $image }}" @selected(old('cover_image', $project->cover_image) === $image)>{{ basename($image) }} ({{ $image }})</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6">
          <label for="gallery_images_text" class="form-label fw-semibold small">Gallery Images (one path per line)</label>
          <textarea id="gallery_images_text" name="gallery_images_text" rows="2" class="form-control">{{ $galleryValue }}</textarea>
        </div>
        <div class="col-12 d-flex flex-wrap gap-4 pt-2">
          <div class="form-check">
            <input type="hidden" name="is_published" value="0" />
            <input id="is_published" name="is_published" type="checkbox" value="1" class="form-check-input" @checked(old('is_published', $project->is_published)) />
            <label for="is_published" class="form-check-label small fw-semibold">Published on live site</label>
          </div>
          <div class="form-check">
            <input type="hidden" name="is_featured" value="0" />
            <input id="is_featured" name="is_featured" type="checkbox" value="1" class="form-check-input" @checked(old('is_featured', $project->is_featured)) />
            <label for="is_featured" class="form-check-label small fw-semibold">Featured case study</label>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
        <a href="{{ route('admin.projects.index') }}" class="ww-btn-outline">Cancel</a>
        <button type="submit" class="ww-btn-dark">{{ $isEdit ? 'Save Changes' : 'Create Case Study' }}</button>
      </div>
    </form>
  </div>
@endsection
