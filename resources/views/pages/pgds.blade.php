@extends('layouts.app')
@section('content')
<div class="page da-page pgd-page" x-data="{mounted:false}" x-init="setTimeout(()=>mounted=true,50)" :class="{'is-mounted':mounted}"
  @mousemove="let r=$el.getBoundingClientRect();$el.style.setProperty('--mx',((event.clientX-r.left)/r.width*100)+'%');$el.style.setProperty('--my',((event.clientY-r.top)/r.height*100)+'%')">
  <div class="bg-glow da-glow" aria-hidden="true"></div>
  <div class="bg-vignette" aria-hidden="true"></div>
  <x-header />
  <div class="da-tabs-wrap"><x-feature-tabs active="pgds" /></div>

  <section class="da-hero">
    <h1 class="da-title reveal">Smarter Way to Deliver Clinical Services</h1>
    <p class="hero-sub reveal pgd-hero-sub">Our all-in-one platform is designed to simplify clinical service delivery,</p>
    <p class="hero-sub reveal pgd-hero-sub">so your team can focus on what matters the most: your patients</p>
    <div class="cta reveal">
      <a class="btn btn-primary" href="{{ route('book-demo') }}"><span>Request a Demo</span></a>
      <a class="btn btn-ghost" href="{{ route('contact') }}"><span>Start Trial</span></a>
    </div>
  </section>

  <section class="da-card pgd-benefits-card">
    <div class="pgd-benefits-grid">
      @foreach([
        [1,'Efficient and cost effective','Streamlined workflows reduce administrative burden and maximise operational efficiency'],
        [2,'Expanded service capability','Enables pharmacies to safely offer a broader range of clinical services'],
        [3,'Highest standards of governance','Built on robust clinical oversight, audit trails, and regulatory compliance'],
        [4,'Highest standards of governance','Built on robust clinical oversight, audit trails, and regulatory compliance'],
      ] as [$num,$title,$body])
      <div class="pgd-benefit">
        <img class="pgd-num-img" src="{{ asset("images/pgd-{$num}.png") }}" alt="{{ $num }}" draggable="false">
        <h3>{{ $title }}</h3>
        <p>{{ $body }}</p>
      </div>
      @endforeach
    </div>
  </section>

  <section class="pgd-packages-section da-full-bleed">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white pgd-packages-title">Everything You Need to Deliver <span class="grad">Care</span></h2>
    <div class="pgd-grid">
      @php
      $packages = [
        ['Flu',' PGD package',false,['Vaccination','BLS and Anaphylaxis','Hepatitis B (for OH)','Influenza training']],
        ['Flu',' and Covid PGD package',true,['Vaccination BLS','Anaphylaxis','Hepatitis B (for OH)','Influenza','Covid']],
        ['Respiratory',' PGD package',false,['Vaccination','BLS and Anaphylaxis','Covid-19','Pneumococcal Disease','Respiratory Syncytial Virus','Influenza training']],
        ['Vaccination',' PGD Bundle',true,['Chickenpox','Covid-19','HPV','Meningitis ACWY','Meningitis B','Pneumococcal Disease','RSV','Shingles']],
        ['Single Vaccination',' PGDs',true,['Chickenpox','Covid-19','HPV','Meningitis ACWY','Meningitis B','Pneumococcal Disease','RSV','Shingles']],
        ['Weight Loss',' PGD',false,['Orlistat','Saxenda','Wegovy','Mounjaro']],
        ['Travel',' PGD bundle',false,['Vaccination','BLS and Anaphylaxis','Altitude Sickness','Cholera','Dengue Fever','DTP','Hep A, B & Typhoid','Malaria','Meningitis ACWY','Rabies','Yellow Fever training']],
        ['Oral',' PGD bundle',true,['Altitude Sickness','Asthma','Erectile dysfunction','Hair loss','Hayfever','Jet Lag','Malaria prophylaxis','Period delay','Psoriasis (topical)','Chlamydia']],
        ['Single Oral',' PGDs',false,['Altitude Sickness','Asthma','Erectile dysfunction','Hair loss','Hayfever','Jet Lag','Malaria prophylaxis','Period delay','Psoriasis (topical)','Chlamydia']],
      ];
      @endphp
      @foreach($packages as [$accent,$title,$highlight,$items])
      <div class="pgd-card {{ $highlight ? 'pgd-card--highlight' : '' }}">
        <h3 class="pgd-card-title"><span class="pgd-card-accent">{{ $accent }}</span>{{ $title }}</h3>
        <ul class="pgd-card-list">
          @foreach($items as $item)<li>{{ $item }}</li>@endforeach
        </ul>
      </div>
      @endforeach
    </div>
  </section>

  <section class="pricing-section sts-pricing-section pgd-pricing-section da-full-bleed">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white">Plan that fits your pharmacy</h2>
    <p class="section-sub center on-dark">Simple, transparent pricing that grows with you.</p>
    <div class="sts-pricing-wrap">
      <div class="price-card sts-price-card">
        <div class="price-head">
          <img class="price-flag" src="{{ asset('images/uk-flag.png') }}" alt="UK">
          <div class="price-head-text"><h3>United Kingdom</h3><p>Introductory Offer</p></div>
          <div class="price-amount"><span class="currency">£</span><span class="value">499</span><span class="vat">+VAT</span></div>
        </div>
        <p class="pgd-per-year">Per Year for all PGDs</p>
        <ul class="sts-perks pgd-perks"><li>Free staff training</li><li>Email support</li><li>All PGDs</li><li>Whatsapp support</li></ul>
        <a class="btn btn-primary price-cta" href="{{ route('contact') }}"><span>Request a callback</span></a>
      </div>
    </div>
  </section>
  <x-footer />
</div>
@endsection
