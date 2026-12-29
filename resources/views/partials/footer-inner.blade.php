<footer>
  <!-- footer area start -->
  <div class="tp-footer-2-area black-bg pt-100 pb-20">
    <div class="container container-1480">
      <div class="row">
        <div class="col-xl-3 col-lg-4 col-md-6 mb-50">
          <div class="tp-footer-2-widget footer-col-2-1">
            <div class="tp-footer-2-widget-logo">
              <a href="{{ route('home') }}">
                <img src="{{ asset('assets/img/logo/logo-white.png') }}" alt="{{ config('webwing.name') }}" />
              </a>
            </div>
            <div class="tp-footer-2-widget-text">
              <p>{{ config('webwing.tagline') }}</p>
            </div>
          </div>
        </div>
        <div class="col-xl-2 col-lg-3 col-md-6 mb-50">
          <div class="tp-footer-2-widget footer-col-2-2">
            <div class="tp-footer-2-widget-menu">
              <h4 class="tp-footer-2-widget-title">Sitemap</h4>
              <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('services.index') }}">Services</a></li>
                <li><a href="{{ route('projects.index') }}">Work &amp; Case Studies</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('faq') }}">Faq</a></li>
                <li><a href="{{ route('contact.index') }}">Contact Us</a></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-lg-5 col-md-6 mb-50">
          <div class="tp-footer-2-widget footer-col-2-3">
            <h4 class="tp-footer-2-widget-title">Office</h4>
            <div class="tp-footer-2-contact-item">
              <span><a href="{{ config('webwing.maps_url') }}" target="_blank" rel="noopener noreferrer">{{ config('webwing.address') }}</a></span>
            </div>
            <div class="tp-footer-2-contact-item">
              <span><a href="tel:{{ config('webwing.phone_href') }}">{{ config('webwing.phone') }}</a></span>
            </div>
            <div class="tp-footer-2-contact-item">
              <span><a href="mailto:{{ config('webwing.email') }}">{{ config('webwing.email') }}</a></span>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-lg-5 col-md-6 mb-50">
          <div class="tp-footer-2-widget footer-col-2-4">
            <div class="tp-footer-2-widget-newslatter">
              <h4 class="tp-footer-2-widget-title">Subscribe to our newsletter</h4>
              <form class="js-newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST" novalidate>
                @csrf
                <input type="hidden" name="source_page" value="{{ request()->path() === '/' ? 'home' : request()->path() }}" />
                <div class="ww-honeypot" aria-hidden="true">
                  <label>Website</label>
                  <input type="text" name="website" tabindex="-1" autocomplete="off" />
                </div>
                <div class="tp-footer-2-input p-relative">
                  <input type="email" name="email" placeholder="Enter your email..." required aria-label="Email address" />
                  <button type="submit" aria-label="Subscribe">
                    <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M15.7767 8.06743C15.9198 8.21703 16 8.41908 16 8.62965C16 8.84022 15.9198 9.04228 15.7767 9.19189L8.92138 16.2938C8.77516 16.4386 8.58094 16.5198 8.37867 16.5206C8.27759 16.5201 8.17746 16.5002 8.08351 16.4614C7.94489 16.4012 7.8266 16.2996 7.74358 16.1697C7.66056 16.0398 7.61651 15.8873 7.61698 15.7316V9.41876H0.761697C0.559684 9.41876 0.365942 9.33563 0.223096 9.18764C0.0802502 9.03964 0 8.83894 0 8.62965C0 8.42038 0.0802502 8.21966 0.223096 8.07168C0.365942 7.92369 0.559684 7.84056 0.761697 7.84056H7.61698V1.52777C7.61651 1.37198 7.66056 1.21953 7.74358 1.08964C7.8266 0.959746 7.94489 0.858218 8.08351 0.797851C8.2242 0.741 8.37756 0.726577 8.52585 0.756252C8.67412 0.785926 8.81125 0.858486 8.92138 0.965535L15.7767 8.06743Z" fill="#F3F3F4" />
                    </svg>
                  </button>
                </div>
                <p class="newsletter-feedback" role="status" aria-live="polite"></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="tp-copyright-2-area tp-copyright-2-bdr-top black-bg">
    <div class="container container-1480">
      <div class="row align-items-center">
        <div class="col-xl-4 col-lg-5">
          <div class="tp-copyright-2-left text-center text-lg-start">
            <p>All rights reserved — {{ date('Y') }} © {{ config('webwing.name') }}</p>
          </div>
        </div>
        <div class="col-xl-8 col-lg-7">
          <div class="tp-copyright-2-social text-center text-lg-end">
            <a class="mb-10" href="{{ route('admin.login') }}">Admin Demo</a>
            <a class="mb-10" href="{{ config('webwing.social.linkedin') }}" target="_blank" rel="noopener noreferrer">Linkedin</a>
            <a class="mb-10" href="{{ config('webwing.social.twitter') }}" target="_blank" rel="noopener noreferrer">Twitter</a>
            <a class="mb-10" href="{{ config('webwing.social.instagram') }}" target="_blank" rel="noopener noreferrer">Instagram</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- footer area end -->
</footer>
