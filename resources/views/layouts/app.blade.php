<!DOCTYPE html>
<html class="no-js" lang="en">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>@yield('title', config('webwing.title_prefix').' | Digital Excellence')</title>
    <meta
      name="description"
      content="@yield('meta_description', config('webwing.default_description'))"
    />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="canonical" href="@yield('canonical', url()->current())" />

    <!-- Open Graph / Social Meta -->
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:site_name" content="{{ config('webwing.name') }}" />
    <meta property="og:title" content="@yield('title', config('webwing.title_prefix').' | Digital Excellence')" />
    <meta property="og:description" content="@yield('meta_description', config('webwing.default_description'))" />
    <meta property="og:url" content="@yield('canonical', url()->current())" />
    <meta property="og:image" content="@yield('og_image', asset('assets/img/inner-about/hero/hero-1.jpg'))" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('title', config('webwing.title_prefix').' | Digital Excellence')" />
    <meta name="twitter:description" content="@yield('meta_description', config('webwing.default_description'))" />
    <meta name="twitter:image" content="@yield('og_image', asset('assets/img/inner-about/hero/hero-1.jpg'))" />

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}" />

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/spacing.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom-animation.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/custom-polish.css') }}" />
    @stack('styles')

    @php
      $organizationSchema = [
          '@context' => 'https://schema.org',
          '@type' => 'Organization',
          'name' => config('webwing.name'),
          'url' => url('/'),
          'logo' => asset('assets/img/logo/logo.png'),
          'description' => config('webwing.default_description'),
          'email' => config('webwing.email'),
          'telephone' => config('webwing.phone'),
          'address' => [
              '@type' => 'PostalAddress',
              'streetAddress' => '17 Mill Lane',
              'addressLocality' => config('webwing.city'),
              'postalCode' => 'LE7 1NS',
              'addressCountry' => 'GB',
          ],
      ];
    @endphp
    <script type="application/ld+json">{!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('head')
  </head>

  <body id="body" class="tp-smooth-scroll tp-magic-cursor">
    @include('partials.preloader')
    @include('partials.magic-cursor')
    @include('partials.back-to-top')
    @include('partials.offcanvas')

    @yield('header')

    <div id="smooth-wrapper">
      <div id="smooth-content">
        @yield('inner_bg_open')
        <main>
          @yield('content')
        </main>
        @yield('footer')
        @yield('inner_bg_close')
      </div>
    </div>

    <!-- Theme & Animation JS (exact load order preserves GSAP ScrollSmoother, ScrollTrigger, SplitText & Three.js) -->
    <script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
    <script src="{{ asset('assets/js/bootstrap-bundle.js') }}"></script>

    <script src="{{ asset('assets/js/gsap.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-scroll-to-plugin.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-scroll-smoother.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-scroll-trigger.js') }}"></script>
    <script src="{{ asset('assets/js/gsap-split-text.js') }}"></script>
    <script src="{{ asset('assets/js/chroma.min.js') }}"></script>

    <script src="{{ asset('assets/js/three.js') }}"></script>
    <script src="{{ asset('assets/js/tween-max.js') }}"></script>
    <script src="{{ asset('assets/js/scroll-magic.js') }}"></script>

    <script src="{{ asset('assets/js/range-slider.js') }}"></script>
    <script src="{{ asset('assets/js/swiper-bundle.js') }}"></script>
    <script src="{{ asset('assets/js/slick.js') }}"></script>
    <script src="{{ asset('assets/js/magnific-popup.js') }}"></script>
    <script src="{{ asset('assets/js/nice-select.js') }}"></script>
    <script src="{{ asset('assets/js/purecounter.js') }}"></script>
    <script src="{{ asset('assets/js/beforeafter.js') }}"></script>
    <script src="{{ asset('assets/js/isotope-pkgd.js') }}"></script>
    <script src="{{ asset('assets/js/imagesloaded-pkgd.js') }}"></script>
    <script src="{{ asset('assets/js/ajax-form.js') }}"></script>
    <script src="{{ asset('assets/js/webgl.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script src="{{ asset('assets/js/tp-cursor.js') }}"></script>
    @stack('scripts')
  </body>
</html>
