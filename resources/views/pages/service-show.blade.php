@extends('layouts.app')

@section('title', 'Web Wing. | '.$service->title)
@section('meta_description', $service->short_description)
@section('og_image', asset($service->image_path))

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
        <a href="{{ route('services.index') }}">Services</a>
        <span>/</span>
        <span class="current">{{ $service->title }}</span>
      </div>
      <div class="row align-items-end gy-4">
        <div class="col-xl-8">
          @if ($service->starting_scope)
            <span class="ww-pill-badge">{{ $service->starting_scope }}</span>
          @endif
          <h1 class="ww-detail-title">{{ $service->title }}</h1>
          <p class="ww-detail-lead">{{ $service->description }}</p>
        </div>
        <div class="col-xl-4 text-xl-end">
          <a class="tp-btn-black-2" href="{{ route('contact.index', ['service' => $service->slug]) }}">
            Request a Quote
            <span class="p-relative">
              <svg class="svg-icon" width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.86041 4.6429C9.94985 4.7377 10 4.86575 10 4.9992C10 5.13264 9.94985 5.2607 9.86041 5.35551L5.57586 9.85624C5.48448 9.94804 5.36309 9.99948 5.23667 10C5.17349 9.99969 5.11092 9.98704 5.0522 9.96246C4.96556 9.9243 4.89163 9.85991 4.83974 9.77759C4.78785 9.69527 4.76032 9.59866 4.76061 9.49994V5.49928H0.476061C0.349802 5.49928 0.228714 5.4466 0.139435 5.35281C0.0501564 5.25903 0 5.13183 0 4.9992C0 4.86657 0.0501564 4.73937 0.139435 4.64559C0.228714 4.55181 0.349802 4.49912 0.476061 4.49912H4.76061V0.49847C4.76032 0.399742 4.78785 0.303131 4.83974 0.220813C4.89163 0.138494 4.96556 0.0741515 5.0522 0.0358946C5.14013 -0.000133693 5.23598 -0.00927405 5.32865 0.00953239C5.42132 0.0283378 5.50703 0.0743215 5.57586 0.142163L9.86041 4.6429Z" fill="currentcolor" />
              </svg>
            </span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="ww-detail-media pb-80">
    <div class="container container-1480">
      <div class="ww-cover-frame">
        <x-picture :src="$service->image_path" :alt="$service->title" :eager="true" fetchpriority="high" />
      </div>
    </div>
  </section>

  <section class="ww-section-pad bg-dark-band">
    <div class="container container-1480">
      <div class="row gy-5">
        <div class="col-lg-5">
          <span class="ww-eyebrow light">Deliverables</span>
          <h2 class="ww-section-heading light">What’s included in {{ $service->title }}</h2>
          <p class="ww-muted-light">{{ $service->subtitle }}</p>
          @if (! empty($service->tech_stack))
            <div class="ww-tag-list mt-4">
              @foreach ($service->tech_stack as $tech)
                <span class="ww-tag dark">{{ $tech }}</span>
              @endforeach
            </div>
          @endif
        </div>
        <div class="col-lg-7">
          <div class="row g-3">
            @foreach ($service->features ?? [] as $feature)
              <div class="col-md-6">
                <div class="ww-deliverable-card">
                  <span class="ww-deliverable-index">0{{ $loop->iteration }}</span>
                  <h3>{{ $feature }}</h3>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  @if (! empty($service->process_steps))
    <section class="ww-section-pad">
      <div class="container container-1480">
        <div class="mb-5">
          <span class="ww-eyebrow">Workflow</span>
          <h2 class="ww-section-heading">How we deliver results</h2>
        </div>
        <div class="row g-4">
          @foreach ($service->process_steps as $step)
            <div class="col-md-6 col-xl-3">
              <div class="ww-process-card">
                <span class="ww-process-num">0{{ $loop->iteration }}</span>
                <h3>{{ $step['title'] ?? '' }}</h3>
                <p>{{ $step['description'] ?? '' }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  @if ($service->projects->isNotEmpty())
    <section class="ww-section-pad pt-0">
      <div class="container container-1480">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
          <div>
            <span class="ww-eyebrow">Case Studies</span>
            <h2 class="ww-section-heading mb-0">Recent {{ $service->title }} Work</h2>
          </div>
          <a href="{{ route('projects.index') }}" class="ww-text-link">View All Case Studies →</a>
        </div>
        <div class="row g-4">
          @foreach ($service->projects as $project)
            <div class="col-md-6">
              @include('partials.project-card', ['project' => $project])
            </div>
          @endforeach
        </div>
      </div>
    </section>
  @endif

  <section class="ww-section-pad bg-soft-band">
    <div class="container container-1480">
      <div class="mb-4">
        <span class="ww-eyebrow">Explore More</span>
        <h2 class="ww-section-heading">Other Capabilities</h2>
      </div>
      <div class="row g-3">
        @foreach ($otherServices as $other)
          <div class="col-md-4">
            <a href="{{ route('services.show', $other->slug) }}" class="ww-other-service-card">
              <span class="ww-other-service-title">{{ $other->title }}</span>
              <span class="ww-other-service-desc">{{ $other->short_description }}</span>
              <span class="ww-other-service-cta">Explore Service →</span>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <div class="sv-big-text-area pb-80 pt-80">
    <div class="container container-1530">
      <div class="sv-small-text-box d-flex justify-content-between">
        <span>{{ $service->title }}</span>
        <span>Tailored For Your Goals</span>
      </div>
      <div class="sv-big-text-box">
        <h4 class="sv-big-text tp-char-animation">
          <a href="{{ route('contact.index', ['service' => $service->slug]) }}">Start Project</a>
        </h4>
      </div>
    </div>
  </div>
@endsection
