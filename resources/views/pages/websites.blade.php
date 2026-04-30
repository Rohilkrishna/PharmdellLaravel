@extends('layouts.app')
@section('content')
<div class="page da-page"
  x-data="{ mounted: false }"
  x-init="setTimeout(() => mounted = true, 50)"
  :class="{ 'is-mounted': mounted }"
  @mousemove="let r=$el.getBoundingClientRect();$el.style.setProperty('--mx',((event.clientX-r.left)/r.width*100)+'%');$el.style.setProperty('--my',((event.clientY-r.top)/r.height*100)+'%')">

  <div class="bg-glow da-glow" aria-hidden="true"></div>
  <div class="bg-vignette" aria-hidden="true"></div>
  <x-header />
  <div class="da-tabs-wrap"><x-feature-tabs active="websites" /></div>

  {{-- Hero --}}
  <section class="da-hero">
    <h1 class="da-title reveal">Branded, conversion-focused webs<span class="grad">ite</span></h1>
    <p class="hero-sub reveal">Promote services, boost bookings, and connect with your app</p>
    <div class="cta reveal">
      <a class="btn btn-primary" href="{{ route('book-demo') }}"><span>Request a Demo</span></a>
      <button class="btn btn-ghost" type="button"><span>Start Trial</span></button>
    </div>
  </section>

  {{-- 3D Fan Carousel --}}
  <section class="web-showcase-section"
    x-data="{
      slide: 0, n: 5,
      slides: ['web-first','web-neils','web-elm-park','web-msn','web-saviour'],
      labels: ['First Website', &quot;Neil's Pharmacy&quot;, 'Elm Park Pharmacy', 'MSN Pharmacy', 'Saviour Pharmacy'],
      paused: false,
      init() { setInterval(() => { if(!this.paused) this.slide = (this.slide+1) % this.n }, 3000) },
      prev() { this.slide = (this.slide - 1 + this.n) % this.n },
      next() { this.slide = (this.slide + 1) % this.n },
      itemStyle(i) {
        const half = Math.floor(this.n / 2);
        const pos = ((i - this.slide + this.n + half) % this.n) - half;
        const absPos = Math.abs(pos);
        const tx = pos * 360;
        const scale = absPos === 0 ? 1 : absPos === 1 ? 0.78 : 0.58;
        const ry = pos * -22;
        const opacity = absPos === 0 ? 1 : absPos === 1 ? 0.6 : 0.3;
        const zIndex = this.n - absPos;
        return 'transform:translateX('+tx+'px) scale('+scale+') rotateY('+ry+'deg);opacity:'+opacity+';z-index:'+zIndex;
      },
      isActive(i) {
        const half = Math.floor(this.n / 2);
        const pos = ((i - this.slide + this.n + half) % this.n) - half;
        return Math.abs(pos) === 0;
      }
    }"
    @mouseenter="paused=true" @mouseleave="paused=false">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white web-showcase-title">
      Reach wide range of patients through your own pharmacy <span class="sts-accent">website</span>
    </h2>
    <div class="web-carousel-wrap">
      <button class="web-nav-btn" @click="prev()" type="button" aria-label="Previous">
        <svg width="18" height="18" viewBox="0 0 20 20" fill="none"><path d="M12 15L7 10L12 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
      <div class="web-carousel-scene">
        <template x-for="(img, i) in slides" :key="i">
          <div class="web-carousel-item"
            :class="{'is-active': isActive(i)}"
            :style="itemStyle(i)">
            <img :src="'/images/'+img+'.png'" :alt="labels[i]" draggable="false">
            <span class="web-carousel-label" x-text="labels[i]"></span>
          </div>
        </template>
      </div>
      <button class="web-nav-btn" @click="next()" type="button" aria-label="Next">
        <svg width="18" height="18" viewBox="0 0 20 20" fill="none"><path d="M8 5L13 10L8 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </button>
    </div>
  </section>

  {{-- Solutions Tabs (white card with side nav + mockup) --}}
  <section class="da-card web-solutions-section"
    x-data="{
      solTab: 0, paused: false,
      tabs: [
        { id:'digital', label:'Digital Pharmacy', badge:null, title:'Build Your Digital Pharmacy', body:'Create a professional online presence that patients trust, with seamless booking, prescription ordering, and 24/7 accessibility.', bullets:['Online prescription ordering','Service bookings 24/7','Patient health records','Digital consultations'] },
        { id:'nhs', label:'NHS Revenue', badge:'£8k+ revenue', title:'Maximise Your NHS Revenue', body:'Streamline NHS service delivery with automated workflows, reducing admin overhead while increasing the range of services you can offer.', bullets:['NHS service promotion page','Automated patient reminders','Claim management tools','Integrated PMR sync'] },
        { id:'private', label:'Private Treatments', badge:'£4.2k+ revenue', title:'Grow Your Private Treatments', body:'Offer and promote private treatments online, from weight loss and travel clinics to women\'s and men\'s health services.', bullets:['Promote private services online','Accept online bookings and payments','Attract new private patients','Increase private treatment revenue'] },
        { id:'efficiency', label:'Increase Efficiency', badge:null, title:'Increase Pharmacy Efficiency', body:'Automate routine tasks, reduce manual workload, and let your team focus on patient care rather than paperwork.', bullets:['Automated dispensing alerts','Staff task management','Real-time reporting dashboard','Inventory tracking'] },
      ],
      init() { setInterval(() => { if(!this.paused) this.solTab = (this.solTab+1) % this.tabs.length }, 2000) }
    }"
    @mouseenter="paused=true" @mouseleave="paused=false">
    <div class="web-sol-layout">

      {{-- Left nav --}}
      <nav class="web-sol-nav">
        <template x-for="(tab, i) in tabs" :key="tab.id">
          <button class="web-sol-nav-btn" :class="{'is-active': solTab===i}" @click="solTab=i" type="button">
            <span class="web-sol-nav-label" x-text="tab.label"></span>
            <span class="web-sol-badge" x-show="tab.badge" x-text="tab.badge"></span>
          </button>
        </template>
      </nav>

      {{-- Center content --}}
      <div class="web-sol-content">
        <h2 class="web-sol-title" x-text="tabs[solTab].title"></h2>
        <p class="web-sol-body" x-text="tabs[solTab].body"></p>
        <ul class="web-sol-bullets">
          <template x-for="b in tabs[solTab].bullets" :key="b">
            <li><span class="web-sol-check" aria-hidden="true"></span><span x-text="b"></span></li>
          </template>
        </ul>
        <button class="web-sol-link" type="button">Explore solution <span aria-hidden="true">→</span></button>
      </div>

      {{-- Right preview mockup --}}
      <div class="web-sol-preview">
        {{-- Digital --}}
        <div class="wsol-mock" x-show="tabs[solTab].id==='digital'">
          <div class="wsol-mock-bar">
            <span class="wsol-mock-dot"></span><span class="wsol-mock-dot"></span><span class="wsol-mock-dot"></span>
          </div>
          <div class="wsol-mock-body">
            <p class="wsol-mock-label">Prescription Request</p>
            <div class="wsol-mock-field">Patient name</div>
            <div class="wsol-mock-field">Date of birth</div>
            <span class="wsol-mock-field-sm">Medication</span><span class="wsol-mock-field-sm" style="margin-left:8px;">GP surgery</span>
            <div class="wsol-mock-submit" style="margin-top:8px;">Submit Request</div>
          </div>
          <div class="wsol-mock-footer">
            <span class="wsol-mock-dot-orange"></span> 24/7 online ordering &nbsp;·&nbsp; Instant confirmation
          </div>
        </div>
        {{-- NHS --}}
        <div class="wsol-mock" x-show="tabs[solTab].id==='nhs'">
          <div class="wsol-mock-bar">
            <span class="wsol-mock-dot"></span><span class="wsol-mock-dot"></span><span class="wsol-mock-dot"></span>
          </div>
          <div class="wsol-mock-body">
            <p class="wsol-mock-label">NHS Services</p>
            <div class="wsol-mock-service-row"><span class="wsol-mock-service-dot"></span><span>Flu Vaccination</span><span class="wsol-mock-book">Book</span></div>
            <div class="wsol-mock-service-row"><span class="wsol-mock-service-dot"></span><span>Blood Pressure Check</span><span class="wsol-mock-book">Book</span></div>
            <div class="wsol-mock-service-row"><span class="wsol-mock-service-dot"></span><span>Contraception Service</span><span class="wsol-mock-book">Book</span></div>
            <div class="wsol-mock-service-row"><span class="wsol-mock-service-dot"></span><span>Smoking Cessation</span><span class="wsol-mock-book">Book</span></div>
          </div>
          <div class="wsol-mock-footer"><span class="wsol-mock-dot-orange"></span> Integrated with your PMR</div>
        </div>
        {{-- Private --}}
        <div class="wsol-mock" x-show="tabs[solTab].id==='private'">
          <div class="wsol-mock-bar">
            <button class="wsol-mock-back" type="button">‹ Back</button>
          </div>
          <div class="wsol-mock-body">
            <div class="wsol-mock-qhead"><span>Weight Loss · Questionnaire</span><span class="wsol-mock-step">2 of 3</span></div>
            <div class="wsol-mock-progress"><div class="wsol-mock-progress-fill"></div></div>
            <p class="wsol-mock-q">Do you have any of the following conditions?</p>
            <div class="wsol-mock-option"><span class="wsol-mock-radio"></span>Type 2 diabetes</div>
            <div class="wsol-mock-option"><span class="wsol-mock-radio"></span>High blood pressure</div>
            <div class="wsol-mock-option"><span class="wsol-mock-radio"></span>None of the above</div>
          </div>
          <div class="wsol-mock-summary">
            <span>● Weight Loss · Hope Street Pharmacy</span>
            <span>● Clinical questionnaire</span>
            <span>● Payment taken only <strong>after approval</strong></span>
          </div>
        </div>
        {{-- Efficiency --}}
        <div class="wsol-mock" x-show="tabs[solTab].id==='efficiency'">
          <div class="wsol-mock-bar">
            <span class="wsol-mock-dot"></span><span class="wsol-mock-dot"></span><span class="wsol-mock-dot"></span>
          </div>
          <div class="wsol-mock-body">
            <p class="wsol-mock-label">Today's Overview</p>
            <div class="wsol-mock-stats">
              <div class="wsol-mock-stat"><span class="wsol-mock-stat-val">48</span><span>Dispensed</span></div>
              <div class="wsol-mock-stat"><span class="wsol-mock-stat-val">12</span><span>Pending</span></div>
              <div class="wsol-mock-stat"><span class="wsol-mock-stat-val">3</span><span>Alerts</span></div>
            </div>
            <div class="wsol-mock-task-label">Staff Tasks</div>
            <div class="wsol-mock-task done"><span class="wsol-mock-task-check">✓</span>Check fridge temperature</div>
            <div class="wsol-mock-task"><span class="wsol-mock-task-check"></span>CD balance count</div>
            <div class="wsol-mock-task"><span class="wsol-mock-task-check"></span>Reorder amoxicillin</div>
          </div>
          <div class="wsol-mock-footer"><span class="wsol-mock-dot-orange"></span> Real-time updates</div>
        </div>
      </div>

    </div>
  </section>

  {{-- Features (4-column) --}}
  <section class="da-card web-features-card">
    <h2 class="section-title center">
      Reach wide range of patients through your <span class="sts-accent">own</span><br>pharmacy website
    </h2>
    <div class="web-features-grid">
      <div class="web-feature web-feature--highlight">
        <h3>Seamless Integration with App&amp;Tap</h3>
        <p>Seamlessly connected with the App&amp;Tap patient app for prescription ordering and service bookings.</p>
      </div>
      <div class="web-feature">
        <h3>Service Booking</h3>
        <p>Allow patients to book services online — vaccinations, consultations, and more.</p>
      </div>
      <div class="web-feature">
        <h3>Prescription Ordering</h3>
        <p>Patients can request repeat prescriptions directly from your website.</p>
      </div>
      <div class="web-feature">
        <h3>Customizable Content</h3>
        <p>Update your pharmacy content, offers, and service listings any time without a developer.</p>
      </div>
    </div>
  </section>

  {{-- Pricing --}}
  <section class="pricing-section da-full-bleed">
    <div class="optimise-swirl" aria-hidden="true"></div>
    <h2 class="section-title center white">Plans that fit your scale</h2>
    <p class="section-sub center on-dark">Simple, transparent pricing that grows with you. Try any plan free for 30 days.</p>
    <div class="pricing-grid web-pricing-grid">
      <div class="price-card">
        <h3 class="web-plan-name">Standard Website</h3>
        <div class="price-amount web-price-amount">
          <span class="currency">£</span><span class="value">2500</span><span class="vat">+VAT</span>
        </div>
        <p class="web-plan-sub">Select from our diverse set of templates</p>
        <p class="web-plan-sub">Customised to your pharmacy branding</p>
        <ul class="price-perks web-perks">
          <li>Customisable Content</li><li>Service Booking</li><li>Prescription ordering</li><li>Branch details</li>
        </ul>
        <a class="btn btn-ghost price-cta web-contact-btn" href="{{ route('contact') }}"><span>Contact Us</span></a>
      </div>
      <div class="price-card">
        <div class="web-premium-head">
          <h3 class="web-plan-name">Premium Website</h3>
          <a class="btn btn-ghost web-contact-btn-sm" href="{{ route('contact') }}"><span>Contact Us</span></a>
        </div>
        <p class="web-everything-label">Everything in standard</p>
        <ul class="price-perks web-perks web-premium-perks">
          <li>Custom made design</li><li>Animations and Transitions</li>
        </ul>
        <a class="btn btn-primary price-cta" href="{{ route('contact') }}"><span>Contact Us</span></a>
      </div>
    </div>
  </section>

  <x-footer />
</div>
@endsection
