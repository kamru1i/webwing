<header>
  <!-- header top area start -->
  <div id="header-sticky" class="tp-header-3-area mt-35 z-index-5">
    <span class="menu-bg"></span>
    <div class="container container-1740">
      <div class="row align-items-center">
        <div class="col-xl-3 col-lg-6 col-md-6 col-6">
          <div class="tp-header-logo tp-header-3-logo">
            <a class="logo-1" href="{{ route('home') }}">
              <img src="{{ asset('assets/img/logo/logo.png') }}" alt="{{ config('webwing.name') }}" />
            </a>
            <a class="logo-2" href="{{ route('home') }}">
              <img src="{{ asset('assets/img/logo/logo-white.png') }}" alt="{{ config('webwing.name') }}" />
            </a>
          </div>
        </div>
        <div class="col-xl-6 col-lg-6 d-none d-xl-block">
          <div class="tp-header-3-menu-wrap text-center">
            <div class="tp-header-3-menu-box d-inline-flex align-items-center justify-content-between">
              <div class="tp-header-3-menu header-main-menu">
                <nav class="tp-main-menu-content" aria-label="Primary navigation">
                  <ul class="text-uppercase">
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
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 col-6">
          <div class="tp-header-3-right d-flex align-items-center justify-content-end">
            <div class="tp-header-3-social d-none d-sm-block">
              <a href="{{ config('webwing.social.twitter') }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
              <a href="{{ config('webwing.social.facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
              <a href="{{ config('webwing.social.instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            </div>
            <button class="tp-header-3-bar tp-offcanvas-open-btn d-xl-none" type="button" aria-label="Open menu">
              <i class="fa-solid fa-bars"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- header top area end -->
</header>
