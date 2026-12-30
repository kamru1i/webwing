<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Admin Login — Web Wing.</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}" />
    <link rel="stylesheet" href="{{ \App\Support\Media::versionedUrl('assets/css/admin.css') }}" />
  </head>
  <body class="ww-admin-body">
    <div class="ww-login-screen">
      <div class="ww-login-card">
        <div class="text-center mb-4">
          <a href="{{ route('home') }}">
            <img src="{{ asset('assets/img/logo/logo.png') }}" alt="Web Wing." style="height: 36px;" />
          </a>
          <h1 class="h4 fw-bold mt-3 mb-1">Agency Admin Console</h1>
          <p class="text-muted small mb-0">Manage inquiries, case studies, services, FAQs &amp; subscribers.</p>
        </div>

        @if (session('status'))
          <div class="alert alert-success small py-2" role="alert">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger small py-2" role="alert">{{ $errors->first() }}</div>
        @endif

        @if (config('webwing.demo_admin_enabled', true))
          <div class="ww-demo-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="small fw-bold text-uppercase" style="letter-spacing: 0.06em;">Portfolio Demo Access</span>
              <span class="badge bg-dark">One-Click</span>
            </div>
            <p class="small text-muted mb-3">
              Reviewing this project? Jump straight in with the demo account (<code>{{ config('webwing.demo_admin_email') }}</code>) to explore analytics, inquiry status workflows, CMS CRUD, and CSV exports.
            </p>
            <form action="{{ route('admin.demo-login') }}" method="POST">
              @csrf
              <button type="submit" class="ww-btn-dark w-100 justify-content-center py-2">
                <i class="fa-solid fa-bolt"></i> Enter Demo Admin Dashboard
              </button>
            </form>
          </div>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST">
          @csrf
          <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email Address</label>
            <input
              id="email"
              name="email"
              type="email"
              class="form-control"
              value="{{ old('email') }}"
              placeholder="demo@webwing.co.uk"
              required
              autocomplete="email"
            />
          </div>
          <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <input
              id="password"
              name="password"
              type="password"
              class="form-control"
              placeholder="Enter password"
              required
              autocomplete="current-password"
            />
          </div>
          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check mb-0">
              <input id="remember" name="remember" type="checkbox" class="form-check-input" value="1" />
              <label for="remember" class="form-check-label small text-muted">Keep me signed in</label>
            </div>
            <a href="{{ route('home') }}" class="small text-decoration-none text-dark fw-semibold">← Back to site</a>
          </div>
          <button type="submit" class="ww-btn-outline w-100 justify-content-center py-2">
            Sign In with Email
          </button>
        </form>
      </div>
    </div>
  </body>
</html>
