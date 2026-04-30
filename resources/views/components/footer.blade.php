@props(['hideSelf' => false])
<footer class="site-footer">
  <div class="footer-col">
    <img class="footer-logo" src="{{ asset('images/pharmdel-logo.png') }}" alt="Pharmdel">
    <p class="sts-footer-tagline">Bespoke Pharmacy Solution</p>
    <small>© 2026 All Rights Reserved</small>
  </div>
  <div class="footer-col">
    <h4>Follow us</h4>
    <div class="socials">
      <a href="https://www.facebook.com/pharmdelapp" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/facebook.png') }}" alt="Facebook" draggable="false"></a>
      <a href="https://www.linkedin.com/company/pharmdel/posts/?feedView=all" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/linkedin.png') }}" alt="LinkedIn" draggable="false"></a>
      <a href="https://www.instagram.com/pharmdel/?igshid=YmMyMTA2M2Y%3D" target="_blank" rel="noopener noreferrer"><img src="{{ asset('images/instagram.png') }}" alt="Instagram" draggable="false"></a>
      <img src="{{ asset('images/figma.png') }}" alt="Figma" draggable="false">
    </div>
    <h4>Call us</h4>
    <p>+44 7307 190 203</p>
  </div>
  <div class="footer-col">
    <h4>Products</h4>
    <ul>
      <li><a href="{{ route('delivery-app') }}">Delivery App</a></li>
      <li><a href="https://www.appandtap.com" target="_blank" rel="noopener noreferrer">Patient App</a></li>
      <li><a href="{{ route('websites') }}">Website</a></li>
      <li><a href="{{ route('scan-to-shelf') }}">Scan to Shelf</a></li>
      <li><a href="{{ route('pgds') }}">PGDs</a></li>
    </ul>
  </div>
  @if(!$hideSelf)
  <div class="footer-col">
    <h4>Company</h4>
    <ul>
      <li><a href="{{ route('contact') }}">Contact Us</a></li>
    </ul>
  </div>
  @endif
  <div class="footer-bottom">
    <span>Privacy Policy</span>
    <span>Terms of Use</span>
    <span>Sales and Refunds</span>
    <span>Legal</span>
    <span>Site Map</span>
  </div>
</footer>
