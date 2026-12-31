<footer class="wf100 footer-three default-footer-bg">

    <!--Partner Logos Start-->
    <div class="partner-logos gradient">
      <div class="container">
        <div class="row">
          @php
            $partnerLogos = [
              ['file' => 'images/sitelogos1.png', 'alt' => 'World Taekwondo Official Partner'],
              ['file' => 'images/sitelogos2.png', 'alt' => 'WT Asia Partner'],
              ['file' => 'images/sitelogos3.png', 'alt' => 'Indian Olympic Association Partner'],
              ['file' => 'images/sitelogos4.png', 'alt' => 'National Sports Partner'],
              ['file' => 'images/sitelogos5.png', 'alt' => 'India Taekwondo Technical Partner'],
              ['file' => 'images/sitelogos6.png', 'alt' => 'India Taekwondo Championship Partner'],
            ];
          @endphp
          <ul class="row">
            @foreach ($partnerLogos as $pl)
              @php $pImg = \App\Services\WebpImageService::attrs($pl['file'], 160, 80); @endphp
              <li class="col-md-2 col-sm-2">
                <img src="{{ $pImg['src'] }}" alt="{{ $pl['alt'] }}" width="{{ $pImg['width'] }}" height="{{ $pImg['height'] }}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='{{ $pImg['fallback'] }}';">
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
    <!--Partner Logos End-->

    <!--Footer Widgets Start-->
    <div class="footer-widgets">
      <div class="container">
        <div class="row">
          <!--Footer Widget Start-->
          @if ($profile)
          <div class="col-lg-4 col-sm-6">
            <div class="footer-widget about-widget">
              <h3 id="footer-about" class="text-dark footer-widget-heading">About {{ str_ireplace('Indiataekwondo', 'India Taekwondo', $profile->title) }}</h3>
              <p class="a-tfi">{{ $profile->smallDescription }}</p>
              <a href="{{ url('taekwondo') }}" class="read-about">More About India Taekwondo</a>
            </div>
          </div>
          @else
          <div class="col-lg-4 col-sm-6">
            <div class="footer-widget about-widget">
              <h3 id="footer-about" class="text-dark footer-widget-heading">About India Taekwondo</h3>
              <p class="a-tfi">Official national governing body for Olympic and Para Taekwondo in India.</p>
              <a href="{{ url('taekwondo') }}" class="read-about">More About India Taekwondo</a>
            </div>
          </div>
          @endif

          <!--Footer Widget End-->
          <!--Footer Widget Start-->
          <div class="col-lg-3 col-sm-6">
            <div class="footer-widget">
              <h3 id="footer-resources" class="text-dark footer-widget-heading">Resources</h3>
              <ul class="quick-links">
                <li><a href="{{ url('/taekwondo') }}"><i class="fas fa-angle-double-right" aria-hidden="true"></i> About India Taekwondo</a></li>
                <li><a href="{{ url('/terms-and-conditions') }}"><i class="fas fa-angle-double-right" aria-hidden="true"></i> Terms and Conditions</a></li>
                <li><a href="{{ url('/privacy-policy') }}"><i class="fas fa-angle-double-right" aria-hidden="true"></i> Privacy Policy</a></li>
                <li><a href="{{ url('/refund-policy') }}"><i class="fas fa-angle-double-right" aria-hidden="true"></i> Refund Policy</a></li>
                <li><a href="{{ url('/contact') }}"><i class="fas fa-angle-double-right" aria-hidden="true"></i> Contact Us</a></li>
              </ul>
            </div>
          </div>
          <!--Footer Widget End-->
          <!--Footer Widget Start-->
          <div class="col-lg-3 col-sm-6">
            <div class="footer-widget contact-widget">
              <h3 id="footer-contact" class="text-dark footer-widget-heading">Contact Detail</h3>
              @if ($profile)
              <address>
                <ul>
                  <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i> {{ $profile->address }}</li>
                  <li><i class="fas fa-phone" aria-hidden="true"></i> {{ $profile->number }}</li>
                  <li><i class="fas fa-envelope" aria-hidden="true"></i> {{ $profile->email }}</li>
                  <li><i class="fas fa-globe" aria-hidden="true"></i> <a href="https://indiataekwondo.com"><i class="fas fa-angle-double-right" aria-hidden="true"></i> indiataekwondo.com</a></li>
                </ul>
              </address>
              @else
              <address>
                <ul>
                  <li><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Mumbai, India</li>
                  <li><i class="fas fa-envelope" aria-hidden="true"></i> indiataekwondo2020@gmail.com</li>
                  <li><i class="fas fa-globe" aria-hidden="true"></i> <a href="https://indiataekwondo.com"><i class="fas fa-angle-double-right" aria-hidden="true"></i> indiataekwondo.com</a></li>
                </ul>
              </address>
              @endif
            </div>
          </div>
          <!--Footer Widget End-->
        </div>
      </div>
    </div>
    <!--Footer Widgets End-->

    <!--Newsletter Start-->
    {{-- <div class="footer-newsletter wf100">
      <div class="container">
        <div class="row">
          <div class="f-newsletter">
            <ul>
              <li class="col-md-5">
                <div class="input-group"> <i class="far fa-user"></i>
                  <input type="text" class="form-control" placeholder="Your Name">
                </div>
              </li>
              <li class="col-md-5">
                <div class="input-group"> <i class="far fa-envelope"></i>
                  <input type="text" class="form-control" placeholder="Your Emaill Address">
                </div>
              </li>
              <li class="col-md-2">
                <button><span>Subscribe</span></button>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div> --}}
    <!--Newsletter End-->
   

    <div class="wf100" style="padding: 10px; background-color: #20273F">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <ul class="topsocial">
              <li><a href="https://www.facebook.com/taekwondoindiaofficial" class="fb" target="_blank" rel="noopener noreferrer" aria-label="Follow India Taekwondo on Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i><span class="sr-only">Follow India Taekwondo on Facebook</span></a></li>
              <li><a href="https://www.instagram.com/taekwondoindia/" class="insta" target="_blank" rel="noopener noreferrer" aria-label="Follow India Taekwondo on Instagram"><i class="fab fa-instagram" aria-hidden="true"></i><span class="sr-only">Follow India Taekwondo on Instagram</span></a></li>
            </ul>
          </div>
          <div class="col-md-4">
            @if ($defaults && !empty($defaults->logo))
            @php $footerLogo = \App\Services\WebpImageService::attrs($defaults->logo, 50, 50); @endphp
            <div class="flogo">
              <a href="{{ url('/') }}" aria-label="India Taekwondo Home">
                <img src="{{ $footerLogo['src'] }}" alt="India Taekwondo Logo" width="50" height="50" loading="lazy" decoding="async" style="width: 50px; height: auto;" onerror="this.onerror=null;this.src='{{ $footerLogo['fallback'] }}';">
              </a>
            </div>
            @endif
          </div>
          <div class="col-md-4">
            <p style="color: #999DA9; font-size: 14px; text-align:center; margin-bottom:0;">
              All Rights Reserved &copy; {{ now()->year }}, India Taekwondo &middot; Updated <time datetime="{{ now()->setTimezone('Asia/Kolkata')->toDateString() }}">{{ now()->setTimezone('Asia/Kolkata')->format('d M Y') }}</time>
            </p>
          </div>
        </div>
      </div>
    </div>

    <button onclick="myFunction()" id="launch_toast_1" style="display:none" >Show Toast</button>
                <!-- <div id="toast" style="display:none" >
                       <div id="img">
                         India Taekwondo
                       </div>
                       <div id="mail_details">
                              Mail has been successfully sent, will get back to you soon..
                       </div>
                      </div> -->
                      <div id="snackbar" >Mail has been send, will contact you soon</div>

  </footer>

  <script>
 function myFunction() {
  var x = document.getElementById("snackbar");
  x.className = "show";
  setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
  
}
</script>
