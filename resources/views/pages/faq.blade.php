@extends('layouts.app')

@section('title', 'Web Wing. | Faq')
@section('meta_description', 'Frequently asked questions about Web Wing services, project timelines, SEO, custom development, and ongoing support.')

@section('header')
  @include('partials.header-inner', ['style' => 'style-2'])
@endsection

@section('inner_bg_open')
  <div class="inner-bg" data-background="{{ \App\Support\Media::bestUrl('assets/img/home/team/team-details-bg.png') }}">
@endsection

@section('footer')
  @include('partials.footer-inner')
@endsection

@section('inner_bg_close')
  </div>
@endsection

@section('content')
  <!-- hero area start -->
  <div class="tm-hero-area tm-hero-ptb">
    <div class="container">
      <div class="row">
        <div class="col-xl-12">
          <div class="tm-hero-content">
            <span class="tm-hero-subtitle">{{ config('webwing.name') }}</span>
            <h4 class="tm-hero-title tp-char-animation">FAQ Page</h4>
          </div>
          <div class="tm-hero-text tp_title_anim">
            <p>
              Frequently asked questions (FAQ)<br />
              to find answers.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- hero area end -->

  <!-- faq area start -->
  <div class="fq-faq-area fq-faq-bdr pt-80 pb-140">
    <div class="container">
      <div class="row">
        <div class="col-xl-8 col-lg-8">
          <div class="ww-faq-controls">
            <div class="ww-faq-search-wrap">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
              <input
                type="search"
                id="faq-search-input"
                class="ww-faq-search-input"
                value="{{ $searchQuery }}"
                placeholder="Search questions (e.g., SEO, timeline, custom)..."
                aria-label="Search frequently asked questions"
              />
            </div>
            <div class="ww-faq-filters" role="group" aria-label="Filter FAQs by category">
              <button
                type="button"
                class="ww-faq-filter-btn {{ $selectedCategory === 'All' ? 'is-active' : '' }}"
                data-faq-category="All"
              >
                All
              </button>
              @foreach ($categories as $category)
                <button
                  type="button"
                  class="ww-faq-filter-btn {{ $selectedCategory === $category ? 'is-active' : '' }}"
                  data-faq-category="{{ $category }}"
                >
                  {{ $category }}
                </button>
              @endforeach
            </div>
          </div>

          <div class="fq-faq-wrapper">
            <div class="tp-service-2-accordion-box">
              <div class="accordion" id="faqAccordion">
                @foreach ($faqs as $faq)
                  @php
                    $collapseId = 'collapseFaq'.$faq->id;
                  @endphp
                  <div
                    class="accordion-items"
                    data-faq-item
                    data-category="{{ $faq->category }}"
                    data-search="{{ mb_strtolower($faq->question.' '.$faq->answer.' '.$faq->category) }}"
                  >
                    <h2 class="accordion-header">
                      <button
                        class="accordion-buttons {{ $loop->first ? '' : 'collapsed' }}"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#{{ $collapseId }}"
                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                        aria-controls="{{ $collapseId }}"
                      >
                        {{ $faq->question }}
                        <span class="accordion-icon"></span>
                      </button>
                    </h2>
                    <div
                      id="{{ $collapseId }}"
                      class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                      data-bs-parent="#faqAccordion"
                    >
                      <div class="accordion-body">
                        <p>{{ $faq->answer }}</p>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
              <div id="faq-empty-state" class="ww-faq-empty {{ $faqs->isEmpty() ? '' : 'd-none' }}">
                <p>No matching questions found. Try another keyword or <a href="{{ route('contact.index') }}">contact our team directly</a>.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-lg-4">
          <div class="fq-faq-sidebar">
            <div class="fq-faq-sidebar-content">
              <h4 class="fq-faq-sidebar-title">Q&amp;A</h4>
              <p>Clear, concise answers to help you understand our services better.</p>
            </div>
            <div class="fq-faq-sidebar-thumb">
              <x-picture src="assets/img/inner-faq/faq/banner-faq.jpg" alt="Web Wing FAQ support" class="w-100" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- faq area end -->

  <!-- big text cta start -->
  <div class="sv-big-text-area pb-80">
    <div class="container container-1530">
      <div class="sv-small-text-box d-flex justify-content-between">
        <span>Powerful Web Solutions</span>
        <span>Smart Digital Growth</span>
      </div>
      <div class="sv-big-text-box">
        <h4 class="sv-big-text tp-char-animation">
          <a href="{{ route('contact.index') }}">Get in Touch</a>
        </h4>
      </div>
    </div>
  </div>
  <!-- big text cta end -->
@endsection

@push('scripts')
  <script>
    (function () {
      var searchInput = document.getElementById('faq-search-input');
      var filterButtons = document.querySelectorAll('[data-faq-category]');
      var items = document.querySelectorAll('[data-faq-item]');
      var emptyState = document.getElementById('faq-empty-state');
      var activeCategory = @js($selectedCategory);

      if (!searchInput || !items.length) {
        return;
      }

      function applyFilters() {
        var query = searchInput.value.trim().toLowerCase();
        var visibleCount = 0;

        items.forEach(function (item) {
          var itemCategory = item.getAttribute('data-category') || '';
          var itemText = item.getAttribute('data-search') || '';
          var matchesCategory = activeCategory === 'All' || itemCategory === activeCategory;
          var matchesQuery = query === '' || itemText.indexOf(query) !== -1;
          var show = matchesCategory && matchesQuery;

          item.style.display = show ? '' : 'none';
          if (show) {
            visibleCount++;
          }
        });

        if (emptyState) {
          emptyState.classList.toggle('d-none', visibleCount > 0);
        }

        if (window.ScrollTrigger && typeof window.ScrollTrigger.refresh === 'function') {
          window.ScrollTrigger.refresh();
        }
      }

      searchInput.addEventListener('input', applyFilters);

      filterButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          activeCategory = button.getAttribute('data-faq-category') || 'All';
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
