@extends('layouts.app')

@section('title', 'Web Wing. | '.$project->title)
@section('meta_description', $project->summary)
@section('og_image', asset($project->cover_image))

@section('header')
  @include('partials.header-inner', ['style' => 'style-2'])
@endsection

@section('footer')
  @include('partials.footer-inner')
@endsection

@section('content')
  <section class="ww-detail-hero">
    <div class="container container-1480">
      <div class="ww-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <a href="{{ route('projects.index') }}">Work</a>
        <span>/</span>
        <span class="current">{{ $project->title }}</span>
      </div>
      <div class="row align-items-end gy-4">
        <div class="col-xl-8">
          <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
            @if ($project->service)
              <a href="{{ route('services.show', $project->service->slug) }}" class="ww-pill-badge">{{ $project->category }}</a>
            @else
              <span class="ww-pill-badge">{{ $project->category }}</span>
            @endif
            <span class="ww-meta-muted">{{ $project->client_name }} · {{ $project->project_year }}</span>
          </div>
          <h1 class="ww-detail-title">{{ $project->title }}</h1>
          <p class="ww-detail-lead">{{ $project->summary }}</p>
        </div>
        <div class="col-xl-4 text-xl-end">
          @if ($project->live_url)
            <a class="tp-btn-black-2" href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer">
              Visit Live Site
            </a>
          @else
            <a class="tp-btn-black-2" href="{{ route('contact.index', ['service' => $project->service?->slug]) }}">
              Start Similar Project
            </a>
          @endif
        </div>
      </div>
    </div>
  </section>

  <section class="pb-60">
    <div class="container container-1480">
      <div class="ww-cover-frame">
        <x-picture :src="$project->cover_image" :alt="$project->title" :eager="true" fetchpriority="high" />
      </div>
    </div>
  </section>

  @if (! empty($project->results))
    <section class="pb-80">
      <div class="container container-1480">
        <div class="row g-3">
          @foreach ($project->results as $metric)
            <div class="col-md-4">
              <div class="ww-metric-tile">
                <div class="ww-metric-value">{{ $metric['value'] ?? '' }}</div>
                <div class="ww-metric-label">{{ $metric['label'] ?? '' }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <section class="ww-section-pad bg-dark-band">
    <div class="container container-1480">
      <div class="row gy-5">
        <div class="col-lg-6">
          <span class="ww-eyebrow light">The Challenge</span>
          <h2 class="ww-section-heading light">What needed solving</h2>
          <p class="ww-prose light">{{ $project->challenge }}</p>
        </div>
        <div class="col-lg-6">
          <span class="ww-eyebrow light">The Solution</span>
          <h2 class="ww-section-heading light">How we engineered it</h2>
          <p class="ww-prose light">{{ $project->solution }}</p>
        </div>
      </div>
      @if (! empty($project->tech_stack))
        <div class="pt-5 mt-5 ww-border-top-dark">
          <span class="ww-eyebrow light mb-3">Technology Stack</span>
          <div class="ww-tag-list">
            @foreach ($project->tech_stack as $tech)
              <span class="ww-tag dark">{{ $tech }}</span>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>

  @if (! empty($project->gallery_images))
    <section class="ww-section-pad">
      <div class="container container-1480">
        <div class="row g-4">
          @foreach ($project->gallery_images as $image)
            <div class="col-md-6">
              <div class="ww-gallery-frame">
                <x-picture :src="$image" :alt="$project->title.' visual '.$loop->iteration" />
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if ($relatedProjects->isNotEmpty())
    <section class="ww-section-pad bg-soft-band">
      <div class="container container-1480">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
          <div>
            <span class="ww-eyebrow">Keep Exploring</span>
            <h2 class="ww-section-heading mb-0">More Case Studies</h2>
          </div>
          <a href="{{ route('projects.index') }}" class="ww-text-link">All Projects →</a>
        </div>
        <div class="row g-4">
          @foreach ($relatedProjects as $related)
            <div class="col-md-6">
              @include('partials.project-card', ['project' => $related])
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection
