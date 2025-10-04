<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Air Design Solution | Expert HVAC Design Services</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('home') }}/css/index.css">
  @stack('css')
  <style>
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
  </style>
</head>

<body>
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
    <nav>
      <a href="{{ route('home') }}" class="logo">
        <i class="fas fa-fan logo-icon"></i>
        <div class="logo-text">Air <span>Design</span> Solution</div>
      </a>

      <ul class="nav-menu">
        <li><a href="{{ route('manual-jds') }}">Manual JDS</a></li>
        <li><a href="{{ route('manual-js') }}">Manual JS</a></li>
        <li><a href="{{ route('radiant-design') }}">Radiant design</a></li>
        <li><a href="{{ route('rescheck') }}">Rescheck</a></li>
        <li><a href="{{ route('plumbing-design') }}">Plumbing</a></li>
        <li><a href="{{ route('electrical') }}">Electrical</a></li>
        <li><a href="{{ route('architecture') }}">Architecture</a></li>
        <li><a href="{{ route('materialTakeoff') }}">Material Takeoff</a></li>
      </ul>

      <div class="nav-actions">
        <a href="{{ route('priceQuote') }}" class="price-quote-btn">Price Quote</a>

        <div class="social-container">
          <div class="social-trigger">
            <i class="fas fa-share-alt"></i>
          </div>
          <div class="social-icons">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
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
  <a href="https://wa.me/15551234567" class="whatsapp-float" target="_blank" title="Chat with us on WhatsApp">
    <i class="fab fa-whatsapp"></i>
  </a>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-content">
        <div class="footer-column">
          <h3>Air Design Solution</h3>
          <p>Doing business in all 50 US States. We offer a variety of services, including Manual JS, Manual JDS,
            Radiant design, Rescheck, and Material takeoff. Whether you're a contractor or a DIY homeowner we're here to
            take care of all your HVAC design needs.</p>
          <div class="footer-social">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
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
            <li>Monday - Friday: 8:00 AM - 6:00 PM</li>
            <li>Saturday: 9:00 AM - 2:00 PM</li>
            <li>Sunday: Closed</li>
            <li>Emergency services available</li>
          </ul>
        </div>

        <div class="footer-column">
          <h3>Contact Info</h3>
          <ul class="footer-links">
            <li><i class="fas fa-map-marker-alt"></i> 123 Design Ave, Engineering City</li>
            <li><i class="fas fa-phone"></i> (555) 123-4567</li>
            <li><i class="fas fa-envelope"></i> info@airdesignsolution.com</li>
            <li><i class="fas fa-clock"></i> Mon-Fri: 8AM-6PM</li>
          </ul>
        </div>
      </div>

      <div class="copyright">
        <p>&copy; 2025 Air Design Solution. All Rights Reserved | Powerd by Techghiant pro | Developed by Talha & Asif
        </p>
      </div>
    </div>
  </footer>

  @stack('js')
  <script src="{{ asset('home') }}/js/index.js"></script>
</body>

</html>