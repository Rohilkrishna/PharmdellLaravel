@extends('layouts.app')
@section('content')
<div
  class="page"
  x-data="{ mounted: false }"
  x-init="setTimeout(() => mounted = true, 50)"
  :class="{ 'is-mounted': mounted }"
  @mousemove="let r=$el.getBoundingClientRect();$el.style.setProperty('--mx',((event.clientX-r.left)/r.width*100)+'%');$el.style.setProperty('--my',((event.clientY-r.top)/r.height*100)+'%')"
>
  <div class="bg-glow" aria-hidden="true"></div>
  <div class="bg-vignette" aria-hidden="true"></div>

  <x-header />

  <main class="hero">
    <h1 class="hero-title reveal">
      <span class="line"></span>
      <span class="line">
        <span class="hero-pharmacy">Pharmacy </span><span class="grad">Delivery App</span>
      </span>
    </h1>
    <p class="hero-sub reveal">All your pharmacy needs on one Platform</p>
    <div class="cta reveal">
      <a class="btn btn-primary" href="{{ route('book-demo') }}">
        <span>Request a Demo</span>
        <svg class="arrow" viewBox="0 0 20 20" aria-hidden="true">
          <path d="M4 10 H15 M11 6 L15 10 L11 14" stroke="currentColor" stroke-width="1.8" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
      <a class="btn btn-ghost" href="{{ route('contact') }}"><span>Contact Us</span></a>
    </div>
  </main>

  <section class="features" aria-label="Features">
    <a href="{{ route('delivery-app') }}" class="feature-card reveal" style="--delay:600ms">
      <div class="feature-glow" aria-hidden="true"></div>
      <div class="feature-icon"><img src="{{ asset('images/delivery-icon.png') }}" alt="" draggable="false"></div>
      <span class="feature-label">Delivery App</span>
    </a>
    <a href="https://www.appandtap.com" target="_blank" rel="noopener noreferrer" class="feature-card reveal" style="--delay:690ms">
      <div class="feature-glow" aria-hidden="true"></div>
      <div class="feature-icon"><img src="{{ asset('images/patient-icon.png') }}" alt="" draggable="false"></div>
      <span class="feature-label">Patient App</span>
    </a>
    <a href="{{ route('pgds') }}" class="feature-card reveal" style="--delay:780ms">
      <div class="feature-glow" aria-hidden="true"></div>
      <div class="feature-icon"><img src="{{ asset('images/pgds-icon.png') }}" alt="" draggable="false"></div>
      <span class="feature-label">PGDs</span>
    </a>
    <a href="{{ route('websites') }}" class="feature-card reveal" style="--delay:870ms">
      <div class="feature-glow" aria-hidden="true"></div>
      <div class="feature-icon"><img src="{{ asset('images/websites-icon.png') }}" alt="" draggable="false"></div>
      <span class="feature-label">Websites</span>
    </a>
    <a href="{{ route('scan-to-shelf') }}" class="feature-card reveal" style="--delay:960ms">
      <div class="feature-glow" aria-hidden="true"></div>
      <div class="feature-icon"><img src="{{ asset('images/scan-to-shelf-icon.png') }}" alt="" draggable="false"></div>
      <span class="feature-label">Scan to Shelf</span>
    </a>
  </section>
</div>
@endsection
