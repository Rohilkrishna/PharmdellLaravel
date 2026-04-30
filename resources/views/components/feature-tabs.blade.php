@props(['active' => ''])
<nav class="feature-tabs" aria-label="Product areas">
  <a href="{{ route('delivery-app') }}" class="feature-tab {{ $active === 'delivery' ? 'is-active' : '' }}">
    <img src="{{ asset('images/delivery-icon.png') }}" alt="" draggable="false">
    <span>Delivery App</span>
  </a>
  <a href="https://www.appandtap.com" target="_blank" rel="noopener noreferrer" class="feature-tab {{ $active === 'patient' ? 'is-active' : '' }}">
    <img src="{{ asset('images/patient-icon.png') }}" alt="" draggable="false">
    <span>Patient App</span>
  </a>
  <a href="{{ route('pgds') }}" class="feature-tab {{ $active === 'pgds' ? 'is-active' : '' }}">
    <img src="{{ asset('images/pgds-icon.png') }}" alt="" draggable="false">
    <span>PGDs</span>
  </a>
  <a href="{{ route('websites') }}" class="feature-tab {{ $active === 'websites' ? 'is-active' : '' }}">
    <img src="{{ asset('images/websites-icon.png') }}" alt="" draggable="false">
    <span>Websites</span>
  </a>
  <a href="{{ route('scan-to-shelf') }}" class="feature-tab {{ $active === 'scan' ? 'is-active' : '' }}">
    <img src="{{ asset('images/scan-to-shelf-icon.png') }}" alt="" draggable="false">
    <span>Scan to Shelf</span>
  </a>
</nav>
