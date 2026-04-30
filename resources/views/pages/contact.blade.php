@extends('layouts.app')
@section('content')
<div class="page ct-page" x-data="{mounted:false}" x-init="setTimeout(()=>mounted=true,50)" :class="{'is-mounted':mounted}"
  @mousemove="let r=$el.getBoundingClientRect();$el.style.setProperty('--mx',((event.clientX-r.left)/r.width*100)+'%');$el.style.setProperty('--my',((event.clientY-r.top)/r.height*100)+'%')">
  <div class="bg-glow da-glow" aria-hidden="true"></div>
  <div class="bg-vignette" aria-hidden="true"></div>
  <x-header />

  {{-- Hero --}}
  <section class="ct-hero">
    <div class="ct-badge reveal">
      <span class="ct-badge-dot"></span>
      CONTACT · WE RESPOND WITHIN 24H
    </div>
    <h1 class="da-title reveal">
      Talk to the <span class="grad">Pharmdel</span> team.
    </h1>
    <p class="hero-sub reveal ct-hero-sub">
      Whether you're scaling a single store or a multi-site group — drop<br>
      us a line and we'll get a tailored demo on the calendar.
    </p>
  </section>

  {{-- Main content --}}
  <section class="ct-main">

    {{-- Left info panel --}}
    <div class="ct-info-panel">
      <div class="ct-hours-card">
        <div class="ct-hours-status">
          <span class="ct-status-dot"></span>
          CLOSED NOW · GMT
        </div>
        <div class="ct-hours-time">
          <span>09</span><span class="ct-colon">:</span><span>00</span>
          <span class="ct-dash"> — </span>
          <span>17</span><span class="ct-colon">:</span><span>30</span>
        </div>
        <div class="ct-hours-sub">Mon — Fri &nbsp;·&nbsp; Live support</div>
      </div>

      <a href="tel:+447307190203" class="ct-contact-card">
        <div class="ct-contact-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 10a19.79 19.79 0 01-3-8.57A2 2 0 012.06 2h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
          </svg>
        </div>
        <div class="ct-contact-body">
          <span class="ct-contact-label">PHONE</span>
          <span class="ct-contact-value">+44 7307 190 203</span>
        </div>
        <span class="ct-card-arrow">↗</span>
      </a>

      <a href="mailto:hello@pharmdel.com" class="ct-contact-card">
        <div class="ct-contact-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="4" width="20" height="16" rx="2" />
            <path d="M2 7l10 7 10-7" />
          </svg>
        </div>
        <div class="ct-contact-body">
          <span class="ct-contact-label">EMAIL</span>
          <span class="ct-contact-value">hello@pharmdel.com</span>
        </div>
        <span class="ct-card-arrow">↗</span>
      </a>

      <div class="ct-stats-row">
        <div class="ct-stat-box">
          <span class="ct-stat-value">&lt; 24h</span>
          <span class="ct-stat-label">AVG. REPLY</span>
        </div>
        <div class="ct-stat-box">
          <span class="ct-stat-value">4.9 / 5</span>
          <span class="ct-stat-label">SUPPORT RATING</span>
        </div>
      </div>
    </div>

    {{-- Right form panel --}}
    <div class="ct-form-panel">
      @if(session('success'))
      <div class="ct-success">
        <div class="ct-success-icon">✓</div>
        <h2>Message sent!</h2>
        <p>Thanks for reaching out. We'll get back to you within 24 hours.</p>
        <a class="btn btn-primary" href="{{ route('home') }}"><span>Back to Home</span></a>
      </div>
      @else
      <div class="ct-form-header">
        <h2 class="ct-form-title">Get in touch</h2>
        <span class="ct-form-sub">— We'll contact you soon</span>
      </div>

      <div x-data="captchaWidget()">
        <form class="ct-form" method="POST" action="{{ route('contact.submit') }}">
          @csrf
          <div class="ct-grid">
            <div class="ct-field">
              <input class="ct-input" type="text" name="first_name" placeholder="First name*" required value="{{ old('first_name') }}">
            </div>
            <div class="ct-field">
              <input class="ct-input" type="text" name="last_name" placeholder="Last name*" required value="{{ old('last_name') }}">
            </div>
            <div class="ct-field">
              <input class="ct-input" type="email" name="email" placeholder="Email*" required value="{{ old('email') }}">
            </div>
            <div class="ct-field">
              <input class="ct-input" type="tel" name="phone" placeholder="Phone number*" required value="{{ old('phone') }}">
            </div>
            <div class="ct-field">
              <input class="ct-input" type="text" name="pharmacy_name" placeholder="Pharmacy name*" required value="{{ old('pharmacy_name') }}">
            </div>
            <div class="ct-field">
              <input class="ct-input" type="text" name="pharmacy_address" placeholder="Pharmacy address*" required value="{{ old('pharmacy_address') }}">
            </div>
            <div class="ct-field">
              <div class="ct-select-wrap">
                <span class="ct-select-label">Default PMR type</span>
                <select class="ct-input ct-select" name="pmr_type">
                  <option value="">— Select —</option>
                  @foreach(['PharmacyX','Positive Solutions','McLernons','Centred Solutions','Optum','RxWeb','Cegedim Rx','Apotec','Titan','Other'] as $p)
                  <option value="{{ $p }}" {{ old('pmr_type')==$p?'selected':'' }}>{{ $p }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="ct-field">
              <input class="ct-input" type="number" name="num_pharmacies" placeholder="No. of pharmacies*" min="1" required value="{{ old('num_pharmacies') }}">
            </div>
            <div class="ct-field ct-field--full">
              <div class="ct-select-wrap">
                <span class="ct-select-label">Purpose</span>
                <select class="ct-input ct-select" name="purpose">
                  <option value="">— Select —</option>
                  @foreach(['Book a Demo','Technical Support','Pricing Enquiry','Partnership','General Enquiry','Other'] as $p)
                  <option value="{{ $p }}" {{ old('purpose')==$p?'selected':'' }}>{{ $p }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="ct-field ct-field--full">
              <textarea class="ct-input ct-textarea" name="message" placeholder="Message" rows="4">{{ old('message') }}</textarea>
            </div>

            {{-- Captcha row --}}
            <div class="ct-captcha-row ct-field--full">
              <div class="ct-captcha-box">
                <span class="ct-captcha-code" x-text="code"></span>
                <button type="button" class="ct-captcha-refresh" @click="refresh()" title="Refresh captcha">↻</button>
              </div>
              <div class="ct-field ct-captcha-field">
                <input class="ct-input" :class="{'ct-input--error': error}" type="text" name="captcha_input"
                  placeholder="Type captcha code*" x-model="input" required autocomplete="off">
                <span class="ct-error-msg" x-show="error">Incorrect code, try again</span>
              </div>
            </div>

            {{-- Footer row --}}
            <div class="ct-form-footer ct-field--full">
              <span class="ct-gdpr">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                  <path d="M7 11V7a5 5 0 0110 0v4" />
                </svg>
                ENCRYPTED · GDPR-COMPLIANT
              </span>
              <button class="btn btn-primary ct-send-btn" type="submit" @click.prevent="if(verify()){$el.closest('form').submit()}">
                <span>SEND →</span>
              </button>
            </div>
          </div>
        </form>
      </div>
      @endif
    </div>
  </section>

  <x-footer :hideSelf="true" />
</div>
@endsection
