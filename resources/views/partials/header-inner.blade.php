@php
  $isTransparent = ($style ?? 'style-2') === 'transparent';
@endphp
<header class="tp-header-height z-index-5">
  <!-- header top area start -->
  <div
    id="header-sticky"
    class="tp-inner-header-area {{ $isTransparent ? '' : 'tp-inner-header-style-2' }} tp-inner-header-mob-space"
  >
    <div class="container container-1800">
      <div class="row align-items-center">
        <div class="col-xl-2 col-lg-6 col-md-6 col-6">
          <div class="tp-inner-header-logo tp-header-logo">
            @if ($isTransparent)
              <a class="ab-logo-1" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo/logo-white.png') }}" alt="{{ config('webwing.name') }}" />
              </a>
              <a class="ab-logo-2" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo/logo.png') }}" alt="{{ config('webwing.name') }}" />
              </a>
            @else
              <a class="logo-1" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo/logo.png') }}" alt="{{ config('webwing.name') }}" />
              </a>
              <a class="logo-2" href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo/logo-white.png') }}" alt="{{ config('webwing.name') }}" />
              </a>
            @endif
          </div>
        </div>
        <div class="col-xl-8 col-lg-8 d-none d-xl-block">
          <div class="tp-inner-header-right-wrap text-center">
            <div class="tp-inner-header-menu header-main-menu">
              <nav class="tp-main-menu-content" aria-label="Primary navigation">
                <ul>
                  <li class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    <a href="{{ route('home') }}">Home</a>
                  </li>
                  <li class="{{ request()->routeIs('services.*') ? 'active' : '' }}">
                    <a href="{{ route('services.index') }}">Services</a>
                  </li>
                  <li class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                    <a href="{{ route('projects.index') }}">Work</a>
                  </li>
                  <li class="{{ request()->routeIs('about') ? 'active' : '' }}">
                    <a href="{{ route('about') }}">About Us</a>
                  </li>
                  <li class="{{ request()->routeIs('faq') ? 'active' : '' }}">
                    <a href="{{ route('faq') }}">Faq</a>
                  </li>
                  <li class="{{ request()->routeIs('contact.*') ? 'active' : '' }}">
                    <a href="{{ route('contact.index') }}">Contact Us</a>
                  </li>
                </ul>
              </nav>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-6 col-md-6 col-6">
          <div class="tp-inner-header-right-action text-end">
            <ul>
              <li>
                <div class="tp-inner-bar">
                  <button class="tp-offcanvas-open-btn" type="button" aria-label="Open menu">
                    <span>
                      <svg width="34" height="10" viewBox="0 0 34 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect y="0.00012207" width="34" height="2" fill="currentcolor" />
                        <rect y="8.00012" width="34" height="2" fill="currentcolor" />
                      </svg>
                    </span>
                  </button>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- header top area end -->
</header>
