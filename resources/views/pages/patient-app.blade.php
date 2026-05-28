@extends('layouts.app')
@section('content')
<div class="page da-page" x-data="{ mounted:false }" x-init="setTimeout(()=>mounted=true,50)" :class="{'is-mounted':mounted}"
  @mousemove="let r=$el.getBoundingClientRect();$el.style.setProperty('--mx',((event.clientX-r.left)/r.width*100)+'%');$el.style.setProperty('--my',((event.clientY-r.top)/r.height*100)+'%')">
  <div class="bg-glow da-glow" aria-hidden="true"></div>
  <div class="bg-vignette" aria-hidden="true"></div>
  <x-header />
  <div class="da-tabs-wrap"><x-feature-tabs active="patient" /></div>
  <section class="da-hero">
    <h1 class="da-title reveal">Pharmdel <span class="grad">Patient App</span></h1>
    <p class="hero-sub reveal">All your pharmacy needs on one Platform</p>
    <div class="cta reveal">
      <a class="btn btn-primary" href="{{ route('book-demo') }}"><span>Request a Demo</span></a>
      <a class="btn btn-ghost" href="{{ route('contact') }}"><span>Start Trial</span></a>
    </div>
  </section>

  <section class="integrations-section da-full-bleed">
    <h2 class="section-title center white">We are integrated with all the PMR<span class="grad">s</span></h2>
    <div class="integrations-card">
      <div class="pmr-row pmr-row-3">
        <div class="pmr-logo"><img src="{{ asset('images/pharmacy-x-logo.png') }}" alt="PharmacyX" draggable="false"></div>
        <div class="pmr-logo"><img src="{{ asset('images/positive-solutions-logo.png') }}" alt="Positive Solutions" draggable="false"></div>
        <div class="pmr-logo"><img src="{{ asset('images/mclerons-logo.png') }}" alt="McLernons" draggable="false"></div>
      </div>
      <div class="pmr-row pmr-row-4">
        <div class="pmr-logo"><img src="{{ asset('images/centred-solutions-logo.png') }}" alt="Centred Solutions" draggable="false"></div>
        <div class="pmr-logo"><img src="{{ asset('images/optum-logo.png') }}" alt="Optum" draggable="false"></div>
        <div class="pmr-logo"><img src="{{ asset('images/rx-web-logo.png') }}" alt="RxWeb" draggable="false"></div>
        <div class="pmr-logo"><img src="{{ asset('images/cegedim-rx-logo.png') }}" alt="Cegedim Rx" draggable="false"></div>
      </div>
      <div class="pmr-row pmr-row-2">
        <div class="pmr-logo"><img src="{{ asset('images/apotec-logo.png') }}" alt="Apotec" draggable="false"></div>
        <div class="pmr-logo"><img src="{{ asset('images/titan-logo.png') }}" alt="Titan" draggable="false"></div>
      </div>
    </div>
  </section>

  <section class="pricing-section da-full-bleed">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white">Plans that fit your scale</h2>
    <p class="section-sub center on-dark">Simple, transparent pricing that grows with you. Try any plan free for 30 days.</p>
    <div class="pricing-grid">
      <div class="price-card">
        <div class="price-head">
          <img class="price-flag" src="{{ asset('images/uk-flag.png') }}" alt="UK">
          <div class="price-head-text"><h3>United Kingdom</h3><p>Integrated with all PMRs</p></div>
          <div class="price-amount"><span class="currency">£</span><span class="value">35</span><span class="vat">+VAT</span></div>
        </div>
        <ul class="price-list"><li>1500 Free deliveries per month</li><li>2 Pence per delivery after 1500</li></ul>
        <ul class="price-perks"><li>Free staff training</li><li>Email support</li><li>No Contract</li><li>Whatsapp support</li><li>30 Days cancellation</li><li>Unlimited Drivers</li><li>1 Month free for 1st branch</li><li>Unlimited Patients</li></ul>
        <a class="btn btn-primary price-cta" href="{{ route('contact') }}"><span>Start 1 month free trial</span></a>
      </div>
      <div class="price-card">
        <div class="price-head">
          <img class="price-flag" src="{{ asset('images/ireland-flag.png') }}" alt="Ireland">
          <div class="price-head-text"><h3>Republic of Ireland</h3><p>For McLernons users only</p></div>
        </div>
        <p class="contact-label">For enquiries reach out to</p>
        <div class="contact-row">
          <span class="contact-pill">pharmdel@mclernons.ie</span>
          <span class="contact-pill">info@pharmdel.com</span>
        </div>
        <ul class="price-perks"><li>Free staff training</li><li>Email support</li><li>No Contract</li><li>Whatsapp support</li><li>30 Days cancellation</li><li>Unlimited Drivers</li><li>1 Month free</li><li>Unlimited Patients</li></ul>
      </div>
    </div>
  </section>
  <x-footer />
</div>
@endsection
