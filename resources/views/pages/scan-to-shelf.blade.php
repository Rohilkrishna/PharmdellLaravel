@extends('layouts.app')
@section('content')
<div class="page da-page" x-data="{ mounted:false, stsActive:0, stsPaused:false,
  init(){ setTimeout(()=>this.mounted=true,50); setInterval(()=>{ if(!this.stsPaused) this.stsActive=(this.stsActive+1)%4; },2000); this.$watch('stsActive', val=>{ if(val<0) return; const list=this.$el.querySelector('.sts-list'); const item=list&&list.querySelectorAll('.accordion-item')[val]; if(!list||!item) return; list.scrollTo({top:item.offsetTop-list.offsetTop-8,behavior:'smooth'}); }); }}"
  :class="{'is-mounted':mounted}"
  @mousemove="let r=$el.getBoundingClientRect();$el.style.setProperty('--mx',((event.clientX-r.left)/r.width*100)+'%');$el.style.setProperty('--my',((event.clientY-r.top)/r.height*100)+'%')">
  <div class="bg-glow da-glow" aria-hidden="true"></div>
  <div class="bg-vignette" aria-hidden="true"></div>
  <x-header />
  <div class="da-tabs-wrap"><x-feature-tabs active="scan" /></div>
  <section class="da-hero">
    <h1 class="da-title reveal">Prescription handout manage<span class="grad">ment</span></h1>
    <p class="hero-sub reveal">All your pharmacy needs on one Platform</p>
    <div class="cta reveal">
      <a class="btn btn-primary" href="{{ route('book-demo') }}"><span>Request a Demo</span></a>
      <a class="btn btn-ghost" href="{{ route('contact') }}"><span>Start Trial</span></a>
    </div>
  </section>

  <section class="da-card sts-card">
    <h2 class="section-title center">Keep a track of all collection <span class="sts-accent">orders</span></h2>
    <div class="sts-body">
      <ul class="sts-list accordion-list safe-accordion"
        @mouseenter="stsPaused=true;stsActive=-1" @mouseleave="stsPaused=false;stsActive=0">
        @foreach([
          ['QR Code Scanning','Scan QR code to place the bag on shelf and before handout so no wrong bag is handed out.'],
          ['Shelf Audit','Perform regular shelf audits to know which bags are there for more than 28 days'],
          ['CD Expiry Warning','Automatic warnings when controlled drugs are approaching their expiry date'],
          ['Scan before handout','Scan prescriptions before handout to ensure the right medication goes to the right patient'],
        ] as $i => [$featureTitle,$featureBody])
        <li class="accordion-item" :class="{'accordion-item--active': stsActive==={{ $i }}}"
          @mouseenter="stsActive={{ $i }}" @click="stsActive={{ $i }}">
          <div class="accordion-content">
            <h3 class="accordion-title"><span class="sts-accent">{{ $featureTitle }}</span></h3>
            <p class="accordion-body">{{ $featureBody }}</p>
          </div>
        </li>
        @endforeach
      </ul>
      <div class="safe-media">
        <img class="safe-img safe-img-1" src="{{ asset('images/track-collection-orders.png') }}" alt="" draggable="false">
        <img class="safe-img safe-img-2" src="{{ asset('images/safe-img-2.png') }}" alt="" draggable="false">
      </div>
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

  <section class="pricing-section sts-pricing-section da-full-bleed">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white">Plans that fit your scale</h2>
    <p class="section-sub center on-dark">Simple, transparent pricing that grows with you.</p>
    <div class="sts-pricing-wrap">
      <div class="price-card sts-price-card">
        <div class="price-head">
          <img class="price-flag" src="{{ asset('images/uk-flag.png') }}" alt="UK">
          <div class="price-head-text"><h3>United Kingdom</h3><p>Integrated with all PMRs</p></div>
          <div class="price-amount"><span class="currency">£</span><span class="value">10</span><span class="vat">+VAT</span></div>
        </div>
        <p class="sts-unlimited-label">Unlimited</p>
        <ul class="sts-perks"><li>Free staff training</li><li>Email support</li><li>No Contract</li><li>Whatsapp support</li><li>30 Days cancellation</li><li>Unlimited Patients</li></ul>
        <button class="btn btn-primary price-cta"><span>Contact Us</span></button>
      </div>
    </div>
  </section>
  <x-footer />
</div>
@endsection
