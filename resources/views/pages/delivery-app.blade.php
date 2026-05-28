@extends('layouts.app')
@section('content')
<div
  class="page da-page"
  x-data="{ mounted: false, platform: 'driver', safeActive: 0, safePaused: false, safeInterval: null,
    init() {
      setTimeout(() => this.mounted = true, 50);
      this.safeInterval = setInterval(() => { if(!this.safePaused) this.safeActive = (this.safeActive+1)%6; }, 2000);
      this.$watch('safeActive', val => {
        if (val < 0) return;
        const list = this.$el.querySelector('.safe-accordion');
        const item = list && list.querySelectorAll('.accordion-item')[val];
        if (!list || !item) return;
        const top = item.offsetTop - list.offsetTop;
        list.scrollTo({ top: top - 8, behavior: 'smooth' });
      });
    }
  }"
  :class="{ 'is-mounted': mounted }"
  @mousemove="let r=$el.getBoundingClientRect();$el.style.setProperty('--mx',((event.clientX-r.left)/r.width*100)+'%');$el.style.setProperty('--my',((event.clientY-r.top)/r.height*100)+'%')"
>
  <div class="bg-glow da-glow" aria-hidden="true"></div>
  <div class="bg-vignette" aria-hidden="true"></div>
  <x-header />

  <div class="da-tabs-wrap">
    <x-feature-tabs active="delivery" />
  </div>

  <section class="da-hero">
    <h1 class="da-title reveal">Pharmdel <span class="grad">Delivery App</span></h1>
    <p class="hero-sub reveal">All your pharmacy needs on one Platform</p>
    <div class="cta reveal">
      <a class="btn btn-primary" href="{{ route('book-demo') }}"><span>Request a Demo</span></a>
      <a class="btn btn-ghost" href="{{ route('contact') }}"><span>Start Trial</span></a>
    </div>
  </section>

  {{-- Platform tabs --}}
  <section class="da-card platform-card">
    <div class="platform-tabbar" role="tablist">
      @foreach([['driver','Driver App'],['dashboard','Pharmacy Dashboard'],['sms','SMS'],['pharmacy','Pharmacy App']] as [$id,$label])
      <button role="tab" class="platform-tab" :class="{ 'is-active': platform === '{{ $id }}' }" @click="platform='{{ $id }}'" type="button">{{ $label }}</button>
      @endforeach
    </div>

    <div x-show="platform === 'driver'" class="platform-body">
      <div class="platform-copy">
        <span class="eyebrow">Mobile App</span>
        <ul class="feature-bullets"><li>Build Route</li><li>Mark Complete/Failed</li><li>Proof of Delivery</li></ul>
        <p class="body-text">Scan QR codes to verify deliveries, capture digital signatures, and manage your full route from one app — purpose-built for pharmacy drivers.</p>
        <div class="store-buttons">
          <button class="store-btn store-btn-img" type="button"><img src="{{ asset('images/app-store.png') }}" alt="App Store" draggable="false"></button>
          <button class="store-btn store-btn-img" type="button"><img src="{{ asset('images/play-store.png') }}" alt="Play Store" draggable="false"></button>
        </div>
      </div>
      <div class="platform-media">
        <img class="phone-image" src="{{ asset('images/driver-app-mobile.png') }}" alt="Pharmdel Driver App" draggable="false">
      </div>
    </div>

    <div x-show="platform === 'dashboard'" class="platform-body platform-body--dashboard">
      <div class="platform-copy">
        <span class="eyebrow">Computer Dashboard</span>
        <ul class="feature-bullets"><li>Track Driver</li><li>View Delivery History</li><li>Manage Deliveries</li></ul>
        <p class="body-text">Full visibility of every delivery in real time. Assign routes, track drivers live, and access comprehensive reports from the pharmacy dashboard.</p>
      </div>
      <div class="platform-media platform-media--dashboard">
        <img class="dashboard-image" src="{{ asset('images/dashboard.png') }}" alt="Pharmacy Dashboard" draggable="false">
      </div>
    </div>

    <div x-show="platform === 'sms'" class="platform-body platform-body--sms">
      <div class="platform-copy">
        <span class="eyebrow">SMS Notifications</span>
        <h2 class="sms-heading">Automated patient updates</h2>
        <p class="body-text">Automatically notify patients when their delivery is on the way and when it has been completed — reducing missed deliveries and inbound calls.</p>
      </div>
      <div class="platform-media sms-media">
        <img class="phone-image" src="{{ asset('images/sms image 1.png') }}" alt="SMS Notifications" draggable="false">
      </div>
    </div>

    <div x-show="platform === 'pharmacy'" class="platform-body">
      <div class="platform-copy">
        <span class="eyebrow">Pharmacy App</span>
        <ul class="feature-bullets"><li>Scan Bags</li><li>Assign Routes</li><li>Collection Orders</li></ul>
        <p class="body-text">Speed up the dispatch process with bulk scanning, bag assignment, and collection order management — all from a tablet on the dispensary counter.</p>
        <div class="store-buttons">
          <button class="store-btn store-btn-img" type="button"><img src="{{ asset('images/app-store.png') }}" alt="App Store" draggable="false"></button>
          <button class="store-btn store-btn-img" type="button"><img src="{{ asset('images/play-store.png') }}" alt="Play Store" draggable="false"></button>
        </div>
      </div>
      <div class="platform-media">
        <img class="phone-image" src="{{ asset('images/driver-app-mobile.png') }}" alt="Pharmdel Pharmacy App" draggable="false">
      </div>
    </div>
  </section>

  {{-- Safe Deliveries --}}
  <section class="da-card safe-card">
    <h2 class="section-title center"><span class="grad">Safe</span> Deliveries</h2>
    <div class="safe-body">
      <ul class="safe-list accordion-list safe-accordion"
        @mouseenter="safePaused=true; safeActive=-1"
        @mouseleave="safePaused=false; safeActive=0"
      >
        @php
        $safeFeatures = [
          ['QR Code Scanning', 'Scan QR Code to book and complete delivery to ensure no wrong parcel is delivered'],
          ['Digital Proof of Delivery', 'Take customer signature and picture of order when completing deliveries'],
          ['Delivery Notes', 'Pharmacy and Driver can write notes with each patient to ensure no message gets lost'],
          ['Customisable Delivery Tags', 'Add tags to your deliveries — CD, Fridge, Urgent etc to mark all important deliveries'],
          ['No Duplicate Deliveries', 'If driver scans same bag again, Pharmdel flags that you are scanning duplicate deliveries'],
          ['No Wrong Bag Delivered', 'With scanning at the time of delivery, Pharmdel tells you if you are delivering wrong bag'],
        ];
        @endphp
        @foreach($safeFeatures as $i => [$featureTitle, $featureBody])
        <li class="accordion-item" :class="{ 'accordion-item--active': safeActive === {{ $i }} }"
          @mouseenter="safeActive={{ $i }}" @click="safeActive={{ $i }}">
          <div class="accordion-content">
            <h3 class="accordion-title">{{ $featureTitle }}</h3>
            <p class="accordion-body">{{ $featureBody }}</p>
          </div>
        </li>
        @endforeach
      </ul>
      <div class="safe-media">
        <img class="safe-img safe-img-1" src="{{ asset('images/safe-img-1.png') }}" alt="" draggable="false">
        <img class="safe-img safe-img-2" src="{{ asset('images/safe-img-2.png') }}" alt="" draggable="false">
      </div>
    </div>
  </section>

  {{-- Optimise Workflow --}}
  <section class="optimise-section da-full-bleed">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white" style="position:relative;z-index:2">Optimise Your <span class="grad">Workflow</span><br>and Save Time.</h2>
    <div class="optimise-grid">
      <div class="opt-row opt-row-top">
        <div class="opt-card">Alternative Addresses</div>
        <div class="opt-card is-highlight">Bulk Reschedule Deliveries</div>
        <div class="opt-card">Dossette Box Scheduling</div>
      </div>
      <div class="opt-row opt-row-mid">
        <div class="opt-card opt-card-tall">
          Area wise delivery<br>Splitting
          <div class="opt-media"><img src="{{ asset('images/area-splitting.png') }}" alt="" draggable="false"></div>
        </div>
        <div class="opt-card opt-card-tall opt-card-tall--route">
          Route<br>Optimisation
          <div class="opt-media"><img src="{{ asset('images/route-optimization.png') }}" alt="" draggable="false"></div>
        </div>
      </div>
      <div class="opt-row opt-row-bot">
        <div class="opt-card is-soft-highlight">Care Home Bulk Drops</div>
        <div class="opt-card">Bulk Scan Deliveries</div>
        <div class="opt-card">Bulk Scan Deliveries</div>
        <div class="opt-card">Bulk Scan Deliveries</div>
      </div>
    </div>
  </section>

  {{-- Reports --}}
  <section class="reports-section da-full-bleed">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white reports-heading" style="position:relative;z-index:2"><span class="rh-line rh-line-1">Monitor what is happening</span><br><span class="rh-line rh-line-2"><span class="grad">with Reports</span></span></h2>
    <div class="reports-inner-card">
      <div class="reports-grid">
        @php
        $reports = [
          ['Fleet Management',                  'report-fleet.png',         true],
          ['Order History and Drop Location',   'report-order-history.png', false],
          ['Monitor All Deliveries',            'report-monitor.png',       false],
          ['Shared & Hybrid Driver',            'report-shared-driver.png', false],
          ['CD Delivery Report',                'report-cd.png',            false],
          ['Driver Miles Record',               'report-driver-miles.png',  false],
          ['Vehicle Inspection',                'report-vehicle.png',       false],
          ['Customised Reports',                'report-custom.png',        false],
        ];
        @endphp
        @foreach($reports as [$label, $icon, $highlight])
        <div class="report-card {{ $highlight ? 'is-highlight' : '' }}">
          <div class="report-icon"><img src="{{ asset('images/' . $icon) }}" alt="{{ $label }}" draggable="false"></div>
          <h3>{{ $label }}</h3>
          <p>Detailed analytics to help you manage and optimise your pharmacy delivery operations.</p>
        </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Integrations --}}
  <section class="integrations-section da-full-bleed">
    <h2 class="section-title center white">We are integrated with all the PMR<span class="grad">s</span></h2>
    <div class="integrations-card">
      @php
      $pmrRows = [
        [['PharmacyX','pharmacy-x-logo'],['Positive Solutions','positive-solutions-logo'],['McLernons','mclerons-logo']],
        [['Centred Solutions','centred-solutions-logo'],['Optum','optum-logo'],['RxWeb','rx-web-logo'],['Cegedim Rx','cegedim-rx-logo']],
        [['Apotec','apotec-logo'],['Titan','titan-logo']],
      ];
      @endphp
      @foreach($pmrRows as $row)
      <div class="pmr-row pmr-row-{{ count($row) }}">
        @foreach($row as [$name,$img])
        <div class="pmr-logo"><img src="{{ asset("images/{$img}.png") }}" alt="{{ $name }}" draggable="false"></div>
        @endforeach
      </div>
      @endforeach
    </div>
  </section>

  {{-- Pricing --}}
  <section class="pricing-section da-full-bleed">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white">Plans that fit your scale</h2>
    <p class="section-sub center on-dark">Simple, transparent pricing that grows with you. Try any plan free for 30 days.</p>
    <div class="pricing-grid">
      <div class="price-card">
        <div class="price-head">
          <img class="price-flag" src="{{ asset('images/uk-flag.png') }}" alt="UK flag">
          <div class="price-head-text"><h3>United Kingdom</h3><p>Integrated with all PMRs</p></div>
          <div class="price-amount"><span class="currency">£</span><span class="value">35</span><span class="vat">+VAT</span></div>
        </div>
        <ul class="price-list"><li>1500 Free deliveries per month</li><li>2 Pence per delivery after 1500 deliveries</li></ul>
        <ul class="price-perks"><li>Free staff training</li><li>Email support</li><li>No Contract</li><li>Whatsapp support</li><li>30 Days cancellation</li><li>Unlimited Drivers</li><li>1 Month free for 1st branch</li><li>Unlimited Patients</li></ul>
        <a class="btn btn-primary price-cta" href="{{ route('book-demo') }}"><span>Get Started</span></a>
      </div>
      <div class="price-card">
        <div class="price-head">
          <img class="price-flag" src="{{ asset('images/ireland-flag.png') }}" alt="Ireland flag">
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
