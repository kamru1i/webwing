@extends('admin.layouts.app')

@section('title', $isEdit ? 'Edit Service' : 'Add Service')
@section('heading', $isEdit ? 'Edit Service: '.$service->title : 'Add New Service')

@section('topbar_actions')
  <a href="{{ route('admin.services.index') }}" class="ww-btn-outline">← Back to Services</a>
@endsection

@section('content')
  @php
    $featuresValue = old('features_text', implode("\n", $service->features ?? []));
    $techValue = old('tech_stack_text', implode("\n", $service->tech_stack ?? []));
    $processValue = old('process_steps_text', collect($service->process_steps ?? [])->map(fn ($s) => ($s['title'] ?? '').' | '.($s['description'] ?? ''))->implode("\n"));
  @endphp

  <div class="ww-card p-4">
    <form action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST">
      @csrf
      @if ($isEdit)
        @method('PUT')
      @endif

      <div class="row g-3">
        <div class="col-md-6">
          <label for="title" class="form-label fw-semibold small">Title *</label>
          <input id="title" name="title" type="text" class="form-control" value="{{ old('title', $service->title) }}" required />
        </div>
        <div class="col-md-6">
          <label for="slug" class="form-label fw-semibold small">Slug (auto-generated if blank)</label>
          <input id="slug" name="slug" type="text" class="form-control" value="{{ old('slug', $service->slug) }}" />
        </div>
        <div class="col-md-8">
          <label for="subtitle" class="form-label fw-semibold small">Subtitle *</label>
          <input id="subtitle" name="subtitle" type="text" class="form-control" value="{{ old('subtitle', $service->subtitle) }}" required />
        </div>
        <div class="col-md-4">
          <label for="starting_scope" class="form-label fw-semibold small">Starting Scope Badge</label>
          <input id="starting_scope" name="starting_scope" type="text" class="form-control" value="{{ old('starting_scope', $service->starting_scope) }}" placeholder="e.g. 2–6 Weeks · Custom Build" />
        </div>
        <div class="col-12">
          <label for="short_description" class="form-label fw-semibold small">Short Description *</label>
          <input id="short_description" name="short_description" type="text" class="form-control" value="{{ old('short_description', $service->short_description) }}" required />
        </div>
        <div class="col-12">
          <label for="description" class="form-label fw-semibold small">Full Description *</label>
          <textarea id="description" name="description" rows="4" class="form-control" required>{{ old('description', $service->description) }}</textarea>
        </div>
        <div class="col-md-6">
          <label for="features_text" class="form-label fw-semibold small">Deliverables (one per line) *</label>
          <textarea id="features_text" name="features_text" rows="5" class="form-control" required>{{ $featuresValue }}</textarea>
        </div>
        <div class="col-md-6">
          <label for="tech_stack_text" class="form-label fw-semibold small">Tech Stack (one per line)</label>
          <textarea id="tech_stack_text" name="tech_stack_text" rows="5" class="form-control">{{ $techValue }}</textarea>
        </div>
        <div class="col-12">
          <label for="process_steps_text" class="form-label fw-semibold small">Process Steps (one per line: <code>Title | Description</code>)</label>
          <textarea id="process_steps_text" name="process_steps_text" rows="4" class="form-control">{{ $processValue }}</textarea>
        </div>
        <div class="col-md-3">
          <label for="display_order" class="form-label fw-semibold small">Display Order</label>
          <input id="display_order" name="display_order" type="number" min="0" class="form-control" value="{{ old('display_order', $service->display_order) }}" />
        </div>
        <div class="col-md-3">
          <label for="accent_color_class" class="form-label fw-semibold small">Accent Class</label>
          <select id="accent_color_class" name="accent_color_class" class="form-select">
            @foreach (['color-1', 'color-2', 'color-3'] as $color)
              <option value="{{ $color }}" @selected(old('accent_color_class', $service->accent_color_class) === $color)>{{ $color }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-6 d-flex align-items-end">
          <div class="form-check mb-2">
            <input type="hidden" name="is_featured" value="0" />
            <input id="is_featured" name="is_featured" type="checkbox" value="1" class="form-check-input" @checked(old('is_featured', $service->is_featured)) />
            <label for="is_featured" class="form-check-label small fw-semibold">Show in Services Overview Grid (Featured)</label>
          </div>
        </div>
        <div class="col-md-6">
          <label for="image_path" class="form-label fw-semibold small">Hero Image Path</label>
          <input id="image_path" name="image_path" type="text" class="form-control" value="{{ old('image_path', $service->image_path ?: 'assets/img/inner-service/service/service-1.jpg') }}" />
        </div>
        <div class="col-md-6">
          <label for="icon_path" class="form-label fw-semibold small">Icon Path</label>
          <input id="icon_path" name="icon_path" type="text" class="form-control" value="{{ old('icon_path', $service->icon_path ?: 'assets/img/home/service/service-icon-1.png') }}" />
        </div>
        <div class="col-md-6">
          <label for="portfolio_image_1" class="form-label fw-semibold small">Portfolio Image 1 Path</label>
          <input id="portfolio_image_1" name="portfolio_image_1" type="text" class="form-control" value="{{ old('portfolio_image_1', $service->portfolio_image_1 ?: 'assets/img/home/portfolio/port-1.jpg') }}" />
        </div>
        <div class="col-md-6">
          <label for="portfolio_image_2" class="form-label fw-semibold small">Portfolio Image 2 Path</label>
          <input id="portfolio_image_2" name="portfolio_image_2" type="text" class="form-control" value="{{ old('portfolio_image_2', $service->portfolio_image_2 ?: 'assets/img/home/portfolio/port-2.jpg') }}" />
        </div>
      </div>

      <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
        <a href="{{ route('admin.services.index') }}" class="ww-btn-outline">Cancel</a>
        <button type="submit" class="ww-btn-dark">{{ $isEdit ? 'Save Changes' : 'Create Service' }}</button>
      </div>
    </form>
  </div>
@endsection
