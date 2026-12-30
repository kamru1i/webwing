@extends('layouts.app')

@section('title', 'Web Wing. | Contact Us')
@section('meta_description', 'Get in touch with Web Wing to discuss your web development, UI/UX design, digital marketing, or technology consulting project.')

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
  <div class="tm-hero-area tm-hero-ptb p-relative">
    <div class="container">
      <div class="row">
        <div class="col-xl-12">
          <div class="tm-hero-content">
            <span class="tm-hero-subtitle">{{ config('webwing.name') }}</span>
            <h4 class="tm-hero-title-big tp-char-animation">
              Get <br />
              in touch
            </h4>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- hero area end -->

  <!-- contact form area start -->
  <div class="cn-contactform-area cn-contactform-style p-relative pb-100">
    <div class="container container-1840">
      <div class="cn-contactform-2-bg black-bg">
        <div class="row">
          <div class="col-xl-6 mx-auto">
            <div class="cn-contactform-wrap">
              <h4 class="cn-contactform-2-title">Send a Message</h4>

              @if (session('contact_success'))
                <p class="ajax-response success mb-25" role="status">{{ session('contact_success') }}</p>
              @endif

              <form id="contact-form" action="{{ route('contact.store') }}" method="POST" novalidate>
                @csrf
                <div class="ww-honeypot" aria-hidden="true">
                  <label for="contact-website">Website</label>
                  <input id="contact-website" name="website" type="text" tabindex="-1" autocomplete="off" />
                </div>

                <div class="cn-contactform-input mb-25">
                  <label for="contact-name">Name</label>
                  <input
                    id="contact-name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    placeholder="John Doe"
                    required
                  />
                  @error('name')
                    <span class="field-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="cn-contactform-input mb-25">
                  <label for="contact-email">Email</label>
                  <input
                    id="contact-email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    required
                  />
                  @error('email')
                    <span class="field-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="row">
                  <div class="col-md-6">
                    <div class="cn-contactform-input mb-25">
                      <label for="contact-service">Service Interested In</label>
                      <select id="contact-service" name="service_interest">
                        <option value="">Select a service (optional)</option>
                        @foreach ($services as $service)
                          <option
                            value="{{ $service->title }}"
                            @selected(old('service_interest', $selectedService) === $service->title)
                          >
                            {{ $service->title }}
                          </option>
                        @endforeach
                      </select>
                      @error('service_interest')
                        <span class="field-error">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="cn-contactform-input mb-25">
                      <label for="contact-budget">Estimated Budget</label>
                      <select id="contact-budget" name="budget">
                        <option value="">Select budget (optional)</option>
                        @foreach ($budgetRanges as $range)
                          <option value="{{ $range }}" @selected(old('budget') === $range)>
                            {{ $range }}
                          </option>
                        @endforeach
                      </select>
                      @error('budget')
                        <span class="field-error">{{ $message }}</span>
                      @enderror
                    </div>
                  </div>
                </div>

                <div class="cn-contactform-input mb-25">
                  <label for="contact-message">Message</label>
                  <textarea
                    id="contact-message"
                    name="message"
                    placeholder="Tell Us About Your Project"
                    required
                  >{{ old('message') }}</textarea>
                  @error('message')
                    <span class="field-error">{{ $message }}</span>
                  @enderror
                </div>

                <div class="cn-contactform-btn">
                  <button class="tp-btn-black-md white-bg w-100" type="submit" data-loading-text="Sending...">
                    Send Message
                  </button>
                  <p class="ajax-response mt-5" role="status" aria-live="polite"></p>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- contact form area end -->

  <!-- support banner start -->
  <div class="cn-contactform-support-area mb-120">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-10">
          <div
            class="cn-contactform-support-bg d-flex align-items-center justify-content-center"
            data-background="{{ \App\Support\Media::bestUrl('assets/img/inner-contact/contact/contact-bg.png') }}"
          >
            <div class="cn-contactform-support-text text-center">
              <span>Reach out to us via the contact form or visit us directly—we’re here to help!</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- support banner end -->

  <!-- office info area start -->
  <div class="cn-contact-2-info-area pb-90">
    <div class="container container-1530">
      <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-6 mb-30 mx-auto">
          <div class="cn-contact-2-content mt-60 text-center">
            <h4 class="cn-contact-2-title">{{ config('webwing.city') }}</h4>
            <div class="cn-contact-2-thumb d-flex justify-content-center">
              <x-picture src="assets/img/inner-contact/contact/contact-3.jpg" alt="Web Wing Leicester office" />
              <x-picture src="assets/img/inner-contact/contact/contact-4.jpg" alt="Web Wing workspace" />
            </div>
            <div class="cn-contact-2-info-details">
              <a class="pb-15" href="{{ config('webwing.maps_url') }}" target="_blank" rel="noopener noreferrer">
                {{ config('webwing.address') }}
              </a>
              <a href="mailto:{{ config('webwing.email') }}">{{ config('webwing.email') }}</a>
              <a href="tel:{{ config('webwing.phone_href') }}">{{ config('webwing.phone') }}</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- office info area end -->
@endsection
