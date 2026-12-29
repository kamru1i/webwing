@extends('layouts.app')

@section('title', 'Web Wing. | Selected Work & Case Studies')
@section('meta_description', 'Browse Web Wing case studies across web development, UI/UX design, digital marketing, and tech consulting with measurable business outcomes.')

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
        <span class="current">Work &amp; Case Studies</span>
      </div>
      <div class="row align-items-end gy-4">
        <div class="col-xl-8">
          <span class="ww-pill-badge">Portfolio Showcase</span>
          <h1 class="ww-detail-title">Selected Work &amp; Case Studies</h1>
          <p class="ww-detail-lead">Real-world architectures, product redesigns, and growth engagements engineered for measurable speed, clarity, and conversion impact.</p>
        </div>
        <div class="col-xl-4">
          <div class="ww-faq-search-wrap mb-0">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input
              type="search"
              id="project-search-input"
              class="ww-faq-search-input"
              value="{{ $searchQuery }}"
              placeholder="Search projects, clients, tech..."
              aria-label="Search case studies"
            />
          </div>
        </div>
      </div>

      <div class="ww-faq-filters mt-4" role="group" aria-label="Filter case studies by category">
        <button
          type="button"
          class="ww-faq-filter-btn {{ $selectedCategory === 'All' ? 'is-active' : '' }}"
          data-project-category="All"
        >
          All Work
        </button>
        @foreach ($categories as $category)
          <button
            type="button"
            class="ww-faq-filter-btn {{ $selectedCategory === $category ? 'is-active' : '' }}"
            data-project-category="{{ $category }}"
          >
            {{ $category }}
          </button>
        @endforeach
      </div>
    </div>
  </section>

  <section class="pb-120">
    <div class="container container-1480">
      <div class="row g-4" id="projects-grid">
        @foreach ($projects as $project)
          <div class="col-md-6" data-project-col>
            @include('partials.project-card', ['project' => $project])
          </div>
        @endforeach
      </div>
      <div id="projects-empty-state" class="ww-faq-empty d-none">
        <p>No matching case studies found. Try another filter or <a href="{{ route('contact.index') }}">start a conversation with us</a>.</p>
      </div>
    </div>
  </section>

  <div class="sv-big-text-area pb-80 pt-40">
    <div class="container container-1530">
      <div class="sv-small-text-box d-flex justify-content-between">
        <span>Built With Craft</span>
        <span>Delivered With Impact</span>
      </div>
      <div class="sv-big-text-box">
        <h4 class="sv-big-text tp-char-animation">
          <a href="{{ route('contact.index') }}">Get in Touch</a>
        </h4>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    (function () {
      var searchInput = document.getElementById('project-search-input');
      var filterButtons = document.querySelectorAll('[data-project-category]');
      var cols = document.querySelectorAll('[data-project-col]');
      var emptyState = document.getElementById('projects-empty-state');
      var activeCategory = '{{ e($selectedCategory) }}';

      if (!cols.length) {
        return;
      }

      function applyFilters() {
        var query = searchInput ? searchInput.value.trim().toLowerCase() : '';
        var visibleCount = 0;

        cols.forEach(function (col) {
          var card = col.querySelector('[data-project-item]');
          if (!card) return;
          var category = card.getAttribute('data-category') || '';
          var text = card.getAttribute('data-search') || '';
          var show = (activeCategory === 'All' || category === activeCategory)
            && (query === '' || text.indexOf(query) !== -1);

          col.style.display = show ? '' : 'none';
          if (show) visibleCount++;
        });

        if (emptyState) {
          emptyState.classList.toggle('d-none', visibleCount > 0);
        }

        if (window.ScrollTrigger && typeof window.ScrollTrigger.refresh === 'function') {
          window.ScrollTrigger.refresh();
        }
      }

      if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
      }

      filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          activeCategory = button.getAttribute('data-project-category') || 'All';
          filterButtons.forEach(function (btn) {
            btn.classList.toggle('is-active', btn === button);
          });
          applyFilters();
        });
      });

      applyFilters();
    })();
  </script>
@endpush
