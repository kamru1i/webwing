<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="robots" content="noindex, nofollow" />
    <title>@yield('title', 'Dashboard') — Web Wing Admin</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}" />
    <link rel="stylesheet" href="{{ \App\Support\Media::versionedUrl('assets/css/admin.css') }}" />
  </head>
  <body class="ww-admin-body">
    @php
      $newInquiryCount = \App\Models\ContactMessage::query()->where('status', 'new')->count();
    @endphp
    <div class="ww-admin-shell">
      <aside class="ww-sidebar">
        <div class="ww-sidebar-brand">
          <a href="{{ route('admin.dashboard') }}">
            <img src="{{ asset('assets/img/logo/logo-white.png') }}" alt="Web Wing" />
          </a>
          <span class="ww-demo-badge">Admin</span>
        </div>

        <div class="ww-nav-section-label">Overview</div>
        <ul class="ww-nav-list">
          <li>
            <a href="{{ route('admin.dashboard') }}" class="ww-nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
              <span class="ww-nav-link-main"><i class="fa-solid fa-gauge-high"></i> Dashboard</span>
            </a>
          </li>
          @if (Route::has('admin.inquiries.index'))
            <li>
              <a href="{{ route('admin.inquiries.index') }}" class="ww-nav-link {{ request()->routeIs('admin.inquiries.*') ? 'is-active' : '' }}">
                <span class="ww-nav-link-main"><i class="fa-solid fa-inbox"></i> Inquiries</span>
                @if ($newInquiryCount > 0)
                  <span class="ww-nav-badge">{{ $newInquiryCount }}</span>
                @endif
              </a>
            </li>
          @endif
          @if (Route::has('admin.subscribers.index'))
            <li>
              <a href="{{ route('admin.subscribers.index') }}" class="ww-nav-link {{ request()->routeIs('admin.subscribers.*') ? 'is-active' : '' }}">
                <span class="ww-nav-link-main"><i class="fa-solid fa-envelope-open-text"></i> Subscribers</span>
              </a>
            </li>
          @endif
        </ul>

        <div class="ww-nav-section-label">Content CMS</div>
        <ul class="ww-nav-list">
          @if (Route::has('admin.projects.index'))
            <li>
              <a href="{{ route('admin.projects.index') }}" class="ww-nav-link {{ request()->routeIs('admin.projects.*') ? 'is-active' : '' }}">
                <span class="ww-nav-link-main"><i class="fa-solid fa-briefcase"></i> Case Studies</span>
              </a>
            </li>
          @endif
          @if (Route::has('admin.services.index'))
            <li>
              <a href="{{ route('admin.services.index') }}" class="ww-nav-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">
                <span class="ww-nav-link-main"><i class="fa-solid fa-layer-group"></i> Services</span>
              </a>
            </li>
          @endif
          @if (Route::has('admin.faqs.index'))
            <li>
              <a href="{{ route('admin.faqs.index') }}" class="ww-nav-link {{ request()->routeIs('admin.faqs.*') ? 'is-active' : '' }}">
                <span class="ww-nav-link-main"><i class="fa-solid fa-circle-question"></i> FAQs</span>
              </a>
            </li>
          @endif
        </ul>

        <div class="ww-sidebar-footer">
          <div class="ww-user-card">
            <div class="ww-user-name">{{ auth()->user()?->name }}</div>
            <div class="ww-user-email">{{ auth()->user()?->email }}</div>
          </div>
          <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="ww-nav-link mb-1">
            <span class="ww-nav-link-main"><i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Site</span>
          </a>
          <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="ww-nav-link w-100 border-0 bg-transparent text-start">
              <span class="ww-nav-link-main"><i class="fa-solid fa-right-from-bracket"></i> Sign Out</span>
            </button>
          </form>
        </div>
      </aside>

      <div class="ww-admin-main">
        <header class="ww-topbar">
          <h1 class="ww-topbar-title">@yield('heading', 'Dashboard')</h1>
          <div class="d-flex align-items-center gap-2">
            @yield('topbar_actions')
          </div>
        </header>

        <main class="ww-content">
          @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
              {{ session('status') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
              <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          @yield('content')
        </main>
      </div>
    </div>

    <script src="{{ asset('assets/js/bootstrap-bundle.js') }}"></script>
    @stack('scripts')
  </body>
</html>
