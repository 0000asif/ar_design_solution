<!DOCTYPE html>
<html lang="en">
@php
$setting = App\Models\Setting::first();
$hours = App\Models\Hour::get();
@endphp

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>{{ $setting->site_title ?? 'Air Design Solution' }}</title>

  {{-- favicon --}}
  @if(!empty($setting->favicon))
  <link rel="icon" href="{{ asset('public/'.$setting->favicon) }}" type="image/x-icon">
  @endif

  <meta name="title" content="{{ $setting->meta_title ?? 'Air Design Solution' }}">
  <meta name="description"
    content="{{ $setting->meta_description ?? 'Expert HVAC Design Services tailored to your needs.' }}">
  <meta name="keywords" content="{{ $setting->meta_keywords ?? 'HVAC, Design, Air Conditioning, Ventilation' }}">


  <meta name="csrf-token" content="{{ csrf_token() }}">

  {{-- Meta Image for social sharing (if needed for OG/SEO) --}}
  @if(!empty($setting->meta_image))
  <meta property="og:image" content="{{ asset('public/'.$setting->meta_image) }}">
  @endif


  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('home') }}/css/index.css">

  @stack('css')
  <style>
    .neon-rain {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
      overflow: hidden;
    }

    .neon-drop {
      position: absolute;
      width: 2px;
      height: 30px;
      border-radius: 2px;
      opacity: 0;
      filter: blur(1px);
      animation: neon-fall linear infinite;
    }

    @keyframes neon-fall {
      0% {
        transform: translateY(-100px);
        opacity: 0;
      }

      10%,
      90% {
        opacity: 0.7;
      }

      100% {
        transform: translateY(100vh);
        opacity: 0;
      }
    }

    .whatsapp-float {
      position: fixed;
      width: 55px;
      height: 55px;
      bottom: 20px;
      right: 20px;
      background-color: #25D366;
      color: #fff;
      border-radius: 50%;
      text-align: center;
      font-size: 28px;
      z-index: 1000;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.2s ease-in-out;
      text-decoration: none;
      cursor: pointer;
    }

    .whatsapp-float:hover {
      transform: scale(1.1);
      color: #fff;
    }

    /* Custom Cursor */
    .cursor {
      position: fixed;
      width: 6px;
      height: 6px;
      border-radius: 50%;
      /* background: var(--primary); */
      pointer-events: none;
      mix-blend-mode: difference;
      z-index: 9999;
      transition: transform 0.2s;
      transform: translate(-50%, -50%);
    }

    .cursor-follower {
      position: fixed;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 2px solid rgba(14, 165, 233, 0.5);
      pointer-events: none;
      z-index: 9998;
      transition: all 0.6s ease;
      transform: translate(-50%, -50%);
    }
  </style>
</head>

<body>

  <!-- Neon Rain Effect -->
  <div class="neon-rain"></div>

  <!-- Custom Cursor -->
  <div class="cursor"></div>
  <div class="cursor-follower"></div>
  <div class="smoke"></div>



  <!-- Promo Banner -->
  <div class="promo-banner">
    Refer your friend and get 10% off your next order!
  </div>

  <!-- Header -->
  <header>
    @php
    // You can fetch them in controller and pass to view OR do a quick lookup
    $serviceSettings = \App\Models\ServiceSetting::pluck('status', 'name');
    @endphp

    <nav>
      <a href="{{ route('home') }}" class="logo">
        <img src="{{ asset('public/'.$setting->logo) }}" alt="logo" width="80">
      </a>

      <ul class="nav-menu">
        @if($serviceSettings['Manual JDS'] ?? false)
        <li>
          <a href="{{ route('manual-jds') }}" class="{{ request()->routeIs('manual-jds') ? 'active' : '' }}">
            Manual JDS
          </a>
        </li>
        @endif

        @if($serviceSettings['Manual JS'] ?? false)
        <li>
          <a href="{{ route('manual-js') }}" class="{{ request()->routeIs('manual-js') ? 'active' : '' }}">
            Manual JS
          </a>
        </li>
        @endif

        @if($serviceSettings['Radiant Design'] ?? false)
        <li>
          <a href="{{ route('radiant-design') }}" class="{{ request()->routeIs('radiant-design') ? 'active' : '' }}">
            Radiant Design
          </a>
        </li>
        @endif

        @if($serviceSettings['Rescheck'] ?? false)
        <li>
          <a href="{{ route('rescheck') }}" class="{{ request()->routeIs('rescheck') ? 'active' : '' }}">
            Rescheck
          </a>
        </li>
        @endif

        @if($serviceSettings['Plumbing'] ?? false)
        <li>
          <a href="{{ route('plumbing-design') }}" class="{{ request()->routeIs('plumbing-design') ? 'active' : '' }}">
            Plumbing
          </a>
        </li>
        @endif

        @if($serviceSettings['Electrical'] ?? false)
        <li>
          <a href="{{ route('electrical') }}" class="{{ request()->routeIs('electrical') ? 'active' : '' }}">
            Electrical
          </a>
        </li>
        @endif

        @if($serviceSettings['Architecture'] ?? false)
        <li>
          <a href="{{ route('architecture') }}" class="{{ request()->routeIs('architecture') ? 'active' : '' }}">
            Architecture
          </a>
        </li>
        @endif

        @if($serviceSettings['Material Takeoff'] ?? false)
        <li>
          <a href="{{ route('materialTakeoff') }}" class="{{ request()->routeIs('materialTakeoff') ? 'active' : '' }}">
            Material Takeoff
          </a>
        </li>
        @endif
      </ul>

      <div class="nav-actions">
        <a href="{{ route('priceQuote') }}" class="price-quote-btn">Price Quote</a>

        <div class="social-container">
          <div class="social-trigger">
            <i class="fas fa-share-alt"></i>
          </div>
          <div class="social-icons">
            <a href="{{ $setting->facebook }}"><i class="fab fa-facebook-f"></i></a>
            <a href="{{ $setting->twitter }}"><i class="fab fa-twitter"></i></a>
            <a href="{{ $setting->linkedin }}"><i class="fab fa-linkedin-in"></i></a>
            <a href="{{ $setting->youtube }}"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
      </div>

      <div class="mobile-menu">
        <i class="fas fa-bars"></i>
      </div>
    </nav>
  </header>


  @yield('content')



  <!-- Price Quote Section -->
  <section class="price-quote-section">
    <div class="container">
      <h2>Price Quote</h2>
      <p>Ready to work with us? Send us your floor plans and we will review them and send you a price quote.</p>
      <a href="{{ route('priceQuote') }}" class="price-quote-btn">Price Quote</a>
    </div>
  </section>

  <!-- WhatsApp Floating Button -->
  <a href="https://wa.me/{{ $setting->whatsapp }}?text=Hi!%20I%20am%20interested%20in%20your%20services"
    class="whatsapp-float" target="_blank" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <h3>{{ $setting->site_title }}</h3>
          <p>{{$setting->short_description}}</p>
          <div class="footer-social">
            <a href="{{ $setting->facebook }}"><i class="fab fa-facebook-f"></i></a>
            <a href="{{ $setting->twitter }}"><i class="fab fa-twitter"></i></a>
            <a href="{{ $setting->linkedin }}"><i class="fab fa-linkedin-in"></i></a>
            <a href="{{ $setting->youtube }}"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <div class="footer-column">
          <h3>Our Services</h3>
          <ul class="footer-links">
            <li><a href="{{ route('manual-jds') }}">Manual JDS Calculations</a></li>
            <li><a href="{{ route('manual-js') }}">Manual J and Manual S</a></li>
            <li><a href="{{ route('radiant-design') }}">Radiant Design</a></li>
            <li><a href="{{ route('rescheck') }}">Rescheck</a></li>
            <li><a href="{{ route('plumbing-design') }}">Plumbing Design</a></li>
            <li><a href="{{ route('electrical') }}">Electrical Design</a></li>
            <li><a href="{{ route('architecture') }}">Architectural Design</a></li>
            <li><a href="{{ route('materialTakeoff') }}">Material Takeoff</a></li>
          </ul>
        </div>

        <div class="footer-column">
          <h3>Business Hours</h3>
          <ul class="footer-links">
            @foreach ($hours as $hour)

            <li>{{ $hour->day }} : {{ $hour->time }}</li>
            @endforeach
          </ul>
        </div>

        <div class="footer-column">
          <h3>Contact Info</h3>
          <ul class="footer-links">
            <li><i class="fas fa-map-marker-alt"></i> {{ $setting->address }}</li>
            <li><i class="fas fa-phone"></i> {{ $setting->phone }}</li>
            <li><i class="fas fa-envelope"></i> {{ $setting->email }}</li>
            <li><i class="fab fa-whatsapp"></i> {{ $setting->whatsapp }}</li>
          </ul>
        </div>
      </div>

      <div class="copyright">
        <p>&copy; {{ $setting->copyright_text }} | Powerd by <a href="https://techgiantpro.com" target="_blank"
            style="color: #25D366">Tech
            Giant Pro</a> | Developed by Talha & Asif
        </p>
      </div>
    </div>
  </footer>

  <script>
    function createNeonRain() {
      const rainContainer = document.querySelector('.neon-rain');
      const dropsCount = 15;
  
      for (let i = 0; i < dropsCount; i++) {
          const drop = document.createElement('div');
          drop.classList.add('neon-drop');
  
          // Random horizontal position (in %)
          const left = Math.random() * 100;
          drop.style.left = `${left}%`;
  
          // Random animation delay and duration
          const delay = Math.random() * 15;
          const duration = 2 + Math.random() * 4;
          drop.style.animationDelay = `${delay}s`;
          drop.style.animationDuration = `${duration}s`;
  
          // Random neon color
          // const colors = ['#fff', '#8b5cf6', '#38bdf8', '#10b981'];
          const colors = ['#fff', '#fff', '#fff', '#fff'];
          const color = colors[Math.floor(Math.random() * colors.length)];
          drop.style.background = `linear-gradient(to bottom, transparent, ${color})`;
          // drop.style.boxShadow = `0 0 4px ${color}, 0 0 7px ${color}`;
  
          rainContainer.appendChild(drop);
      }
  }
  
  document.addEventListener("DOMContentLoaded", function () {
      createNeonRain();
  });
  </script>

  @stack('js')
  <script src="{{ asset('home') }}/js/index.js"></script>
</body>

</html>