@extends('layouts.app')
@section('content')
<div class="page bd-page" x-data="{mounted:false}" x-init="setTimeout(()=>mounted=true,50)" :class="{'is-mounted':mounted}"
  @mousemove="let r=$el.getBoundingClientRect();$el.style.setProperty('--mx',((event.clientX-r.left)/r.width*100)+'%');$el.style.setProperty('--my',((event.clientY-r.top)/r.height*100)+'%')">
  <div class="bg-glow da-glow" aria-hidden="true"></div>
  <div class="bg-vignette" aria-hidden="true"></div>
  <x-header />

  <section class="bd-hero">
    <h1 class="da-title reveal">Book a demo sessi<span class="grad">on</span></h1>
    <p class="hero-sub reveal">Go through the system with us and take a peek at how we can help you solve pharmacy solutions</p>
  </section>

  @if(session('booked'))
  <div class="da-card bd-card">
    <div class="bd-success">
      <div class="bd-success-icon">✓</div>
      <h2>Demo booked!</h2>
      <p><strong>{{ session('booked.date') }}</strong> at <strong>{{ session('booked.time') }}</strong><br>A confirmation will be sent shortly.</p>
      <a class="btn btn-primary" href="{{ route('home') }}"><span>Back to Home</span></a>
    </div>
  </div>
  @else
  <div class="da-card bd-card" x-data="bookDemo">

    {{-- Step indicator --}}
    <div class="bd-steps">
      @foreach([1=>'Products',2=>'Date',3=>'Time',4=>'Details'] as $n => $label)
      <div class="bd-step" :class="{ 'active': step==={{ $n }}, 'done': step>{{ $n }} }">
        <span class="bd-step-dot" x-text="step > {{ $n }} ? '✓' : '{{ $n }}'"></span>
        <span class="bd-step-label">{{ $label }}</span>
      </div>
      @endforeach
    </div>

    {{-- Step 1: Products --}}
    <div class="bd-step-body" x-show="step===1">
      <h2 class="bd-step-title">I am interested in <span class="bd-light">(Select all that apply)</span></h2>
      <div class="bd-checkboxes">
        <template x-for="p in products_list" :key="p">
          <label class="bd-checkbox-row" :class="{'is-checked': products.includes(p)}" @click="toggleProduct(p)">
            <span class="bd-custom-check" :class="{'is-checked': products.includes(p)}"></span>
            <span x-text="p"></span>
          </label>
        </template>
      </div>
      <div class="bd-nav bd-nav--right">
        <button class="btn btn-primary" type="button" @click="goNext()" :disabled="products.length===0"><span>Continue</span></button>
      </div>
    </div>

    {{-- Step 2: Date --}}
    <div class="bd-step-body" x-show="step===2">
      <h2 class="bd-step-title">Select a date</h2>
      <div class="bd-cal-wrap">
        <div class="bd-cal">
          <div class="bd-cal-head">
            <button class="bd-cal-nav" type="button" @click="cal_prevMonth()" :disabled="cal_isCurrentMonth()">‹</button>
            <span class="bd-cal-month" x-text="cal_month_label"></span>
            <button class="bd-cal-nav" type="button" @click="cal_nextMonth()">›</button>
          </div>
          <div class="bd-cal-grid">
            <template x-for="d in ['M','T','W','T','F','S','S']"><span class="bd-cal-dow" x-text="d"></span></template>
            <template x-for="(c,i) in cal_cells_data" :key="i">
              <button type="button"
                class="bd-cal-day"
                :class="{'other':c.type!=='cur','past':cal_isPast(c),'selected':cal_isSelected(c)}"
                :disabled="c.type!=='cur'||cal_isPast(c)"
                @click="cal_selectDate(c)"
                x-text="c.day">
              </button>
            </template>
          </div>
        </div>
        <div class="bd-date-pill" x-show="formatted">
          <span class="bd-date-pill-dot"></span>
          <span x-text="formatted"></span>
        </div>
      </div>
      <div class="bd-nav">
        <button class="btn btn-ghost" type="button" @click="goBack()"><span>Back</span></button>
        <button class="btn btn-primary" type="button" @click="goNext()" :disabled="!formatted"><span>Continue</span></button>
      </div>
    </div>

    {{-- Step 3: Time --}}
    <div class="bd-step-body" x-show="step===3">
      <h2 class="bd-step-title">Select a time</h2>
      <div class="bd-date-pill bd-date-pill--sm" x-show="formatted">
        <span class="bd-date-pill-dot"></span>
        <span x-text="formatted"></span>
      </div>
      <div class="bd-time-grid">
        <template x-for="t in times" :key="t">
          <button type="button" class="bd-time-slot" :class="{'selected': time===t}" @click="time=t" x-text="t"></button>
        </template>
      </div>
      <div class="bd-nav">
        <button class="btn btn-ghost" type="button" @click="goBack()"><span>Back</span></button>
        <button class="btn btn-primary" type="button" @click="goNext()" :disabled="!time"><span>Continue</span></button>
      </div>
    </div>

    {{-- Step 4: Details --}}
    <div class="bd-step-body" x-show="step===4">
      <h2 class="bd-step-title">Your details</h2>
      <form method="POST" action="{{ route('book-demo.submit') }}">
        @csrf
        <input type="hidden" name="date" :value="formatted">
        <input type="hidden" name="time" :value="time">
        <div class="bd-details-layout">
          <div class="bd-summary">
            <p class="bd-summary-label">Products</p>
            <template x-for="prod in products" :key="prod">
              <p class="bd-summary-val bd-summary-val--sm" x-text="prod"></p>
            </template>
            <p class="bd-summary-label">Date</p>
            <p class="bd-summary-val" x-text="formatted || '—'"></p>
            <p class="bd-summary-label">Time</p>
            <p class="bd-summary-val" x-text="time || '—'"></p>
          </div>
          <div class="bd-form-grid">
            <div class="bd-field-group"><label class="bd-label">First Name</label><input class="bd-input" type="text" name="first_name" required></div>
            <div class="bd-field-group"><label class="bd-label">Last Name</label><input class="bd-input" type="text" name="last_name" required></div>
            <div class="bd-field-group"><label class="bd-label">Pharmacy / Group Name</label><input class="bd-input" type="text" name="pharmacy" required></div>
            <div class="bd-field-group">
              <label class="bd-label">PMR Type</label>
              <select class="bd-input bd-select" name="pmr">
                <option value="">Select PMR</option>
                @foreach(['PharmacyX','Positive Solutions','McLernons','Centred Solutions','Optum','RxWeb','Cegedim Rx','Apotec','Titan','Other'] as $pmr)
                <option>{{ $pmr }}</option>
                @endforeach
              </select>
            </div>
            <div class="bd-field-group"><label class="bd-label">Pharmacy Address</label><input class="bd-input" type="text" name="address"></div>
            <div class="bd-field-group"><label class="bd-label">No. of Branches</label><input class="bd-input" type="number" name="branches" min="1"></div>
            <div class="bd-field-group bd-field-group--full"><label class="bd-label">Notes</label><textarea class="bd-input bd-textarea" name="notes" rows="3"></textarea></div>
            <div class="bd-form-actions">
              <button class="btn btn-primary" type="submit"><span>Submit</span></button>
              <button class="btn btn-ghost" type="button" @click="goBack()"><span>Back</span></button>
            </div>
          </div>
        </div>
      </form>
    </div>

  </div>
  @endif

  <x-footer />
</div>
@endsection
