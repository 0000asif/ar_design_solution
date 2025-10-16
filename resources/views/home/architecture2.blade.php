<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Architectural Design Services | Air Design Solution</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    :root {
      --primary: #0ea5e9;
      --primary-dark: #0284c7;
      --primary-light: #38bdf8;
      --accent: #8b5cf6;
      --dark: #0f172a;
      --darker: #020617;
      --light: #f1f5f9;
      --gray: #64748b;
      --gray-dark: #334155;
      --teal: #10b981;
      --teal-light: #34d399;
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

    /* Smoke Particles */
    .smoke {
      position: fixed;
      pointer-events: none;
      z-index: 9997;
      opacity: 0;
    }

    .smoke-particle {
      position: absolute;
      width: 8px;
      height: 8px;
      background: rgba(255, 255, 255, 0.7);
      border-radius: 50%;
      filter: blur(2px);
    }

    body {
      background-color: var(--darker);
      color: var(--light);
      line-height: 1.6;
      overflow-x: hidden;
    }

    .container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Promo Banner */
    .promo-banner {
      background: linear-gradient(90deg, var(--accent) 0%, var(--primary) 100%);
      padding: 10px 0;
      text-align: center;
      font-weight: 600;
      font-size: 0.9rem;
      position: relative;
      overflow: hidden;
    }

    .promo-banner::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      animation: shine 3s infinite;
    }

    @keyframes shine {
      0% {
        left: -100%;
      }

      100% {
        left: 100%;
      }
    }


    /* Header & Navigation */
    header {
      background-color: rgba(15, 23, 42, 0.95);
      backdrop-filter: blur(10px);
      position: sticky;
      top: 0;
      width: 100%;
      z-index: 1000;
      border-bottom: 1px solid rgba(51, 65, 85, 0.5);
    }

    nav {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 0;
      max-width: 1200px;
      margin: 0 auto;
      padding-left: 20px;
      padding-right: 20px;
    }

    .logo {
      display: flex;
      align-items: center;
      text-decoration: none;
    }

    .logo-icon {
      font-size: 1.8rem;
      color: var(--primary);
      margin-right: 10px;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% {
        transform: scale(1);
      }

      50% {
        transform: scale(1.1);
      }

      100% {
        transform: scale(1);
      }
    }

    .logo-text {
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--light);
    }

    .logo-text span {
      color: var(--primary);
    }

    .nav-menu {
      display: flex;
      list-style: none;
    }

    .nav-menu li {
      margin: 0 12px;
      position: relative;
    }

    .nav-menu a {
      color: var(--light);
      text-decoration: none;
      font-weight: 500;
      transition: color 0.3s;
      padding: 5px 0;
      font-size: 0.9rem;
      white-space: nowrap;
    }

    .nav-menu a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background-color: var(--primary);
      transition: width 0.3s;
    }

    .nav-menu a:hover::after {
      width: 100%;
    }

    .nav-menu a:hover,
    .nav-menu a.active {
      color: var(--primary);
    }

    .nav-actions {
      display: flex;
      align-items: center;
    }

    .price-quote-btn {
      background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
      color: var(--darker);
      padding: 10px 18px;
      border-radius: 30px;
      font-weight: 600;
      text-decoration: none;
      margin-right: 20px;
      position: relative;
      overflow: hidden;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
      font-size: 0.9rem;
      white-space: nowrap;
    }

    .price-quote-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .price-quote-btn:hover::before {
      left: 100%;
    }

    .price-quote-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
      animation: buttonGlow 1.5s infinite alternate;
    }

    @keyframes buttonGlow {
      0% {
        box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
      }

      100% {
        box-shadow: 0 6px 25px rgba(14, 165, 233, 0.7);
      }
    }

    .social-container {
      position: relative;
    }

    .social-trigger {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: var(--gray-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--light);
      transition: all 0.3s;
      cursor: pointer;
    }

    .social-trigger:hover {
      background: var(--primary);
      transform: rotate(90deg);
    }

    .social-icons {
      position: absolute;
      top: 50px;
      right: 0;
      background: rgba(15, 23, 42, 0.9);
      border-radius: 10px;
      padding: 10px;
      display: none;
      flex-direction: column;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
      backdrop-filter: blur(10px);
      z-index: 1001;
    }

    .social-container:hover .social-icons {
      display: flex;
    }

    .social-icons a {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      background: var(--gray-dark);
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--light);
      margin: 5px 0;
      transition: all 0.3s;
      text-decoration: none;
    }

    .social-icons a:hover {
      background: var(--primary);
      transform: translateY(-3px) scale(1.1);
    }

    .mobile-menu {
      display: none;
      font-size: 1.5rem;
      cursor: pointer;
    }

    /* Hero Section */
    .hero {
      padding: 60px 0;
      text-align: center;
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
    }

    .hero-title {
      font-size: 3rem;
      margin-bottom: 20px;
      line-height: 1.2;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
      font-size: 1.3rem;
      color: var(--gray);
      max-width: 800px;
      margin: 0 auto 30px;
    }

    .hero-btn {
      background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
      color: var(--darker);
      padding: 12px 30px;
      border-radius: 30px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
    }

    .hero-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
    }

    /* Design Showcase Section */
    .designs-section {
      padding: 80px 0;
      background-color: rgba(15, 23, 42, 0.7);
    }

    .section-title {
      text-align: center;
      margin-bottom: 50px;
    }

    .section-title h2 {
      font-size: 2.5rem;
      margin-bottom: 15px;
      position: relative;
      display: inline-block;
      color: var(--primary);
    }

    .section-title h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 4px;
      background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
      border-radius: 2px;
    }

    .section-title p {
      color: var(--gray);
      max-width: 600px;
      margin: 0 auto;
    }

    /* Filter Controls */
    .filter-controls {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 40px;
      flex-wrap: wrap;
    }

    .filter-btn {
      background: rgba(30, 41, 59, 0.7);
      color: var(--light);
      border: 1px solid var(--gray-dark);
      padding: 10px 20px;
      border-radius: 30px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .filter-btn.active,
    .filter-btn:hover {
      background: var(--primary);
      color: var(--darker);
    }

    /* Designs Grid */
    .designs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 30px;
      margin-bottom: 40px;
    }

    .design-card {
      background: linear-gradient(145deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%);
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.4s;
      border: 1px solid rgba(51, 65, 85, 0.3);
    }

    .design-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .design-img {
      height: 200px;
      background-size: cover;
      background-position: center;
      transition: transform 0.5s;
      position: relative;
      overflow: hidden;
    }

    .design-card:hover .design-img {
      transform: scale(1.05);
    }

    .design-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      background: var(--teal);
      color: var(--darker);
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .design-content {
      padding: 20px;
    }

    .design-content h3 {
      font-size: 1.3rem;
      margin-bottom: 10px;
      color: var(--primary);
    }

    .design-content p {
      color: var(--gray);
      margin-bottom: 15px;
      font-size: 0.9rem;
      min-height: 60px;
    }

    .design-features {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 15px;
    }

    .feature-tag {
      background: rgba(14, 165, 233, 0.2);
      color: var(--primary-light);
      padding: 5px 10px;
      border-radius: 15px;
      font-size: 0.8rem;
    }

    .design-price {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 15px;
    }

    .price-tag {
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--teal);
    }

    .buy-btn {
      background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
      color: var(--darker);
      padding: 8px 15px;
      border-radius: 20px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s;
      font-size: 0.9rem;
      border: none;
      cursor: pointer;
    }

    .buy-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 10px rgba(14, 165, 233, 0.3);
    }

    /* See More Button */
    .see-more-container {
      text-align: center;
      margin-top: 40px;
    }

    .see-more-btn {
      background: transparent;
      color: var(--primary);
      border: 2px solid var(--primary);
      padding: 12px 30px;
      border-radius: 30px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      font-size: 1rem;
    }

    .see-more-btn:hover {
      background: var(--primary);
      color: var(--darker);
    }

    .hidden {
      display: none;
    }

    /* Services Section */
    .services-section {
      padding: 80px 0;
      background-color: rgba(2, 6, 23, 0.8);
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .service-card {
      background: linear-gradient(145deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%);
      border-radius: 15px;
      padding: 30px;
      text-align: center;
      border: 1px solid rgba(51, 65, 85, 0.3);
      transition: all 0.3s;
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }

    .service-icon {
      font-size: 3rem;
      color: var(--primary);
      margin-bottom: 20px;
    }

    .service-card h3 {
      font-size: 1.5rem;
      margin-bottom: 15px;
      color: var(--light);
    }

    .service-card p {
      color: var(--gray);
    }

    /* Price Quote Section */
    .price-quote-section {
      padding: 100px 0;
      text-align: center;
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
    }

    .price-quote-section h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
      color: var(--primary);
    }

    .price-quote-section p {
      color: var(--gray);
      max-width: 600px;
      margin: 0 auto 30px;
      font-size: 1.1rem;
    }

    /* Footer */
    footer {
      background-color: rgba(15, 23, 42, 0.9);
      padding: 60px 0 30px;
      border-top: 1px solid rgba(51, 65, 85, 0.5);
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .footer-column h3 {
      font-size: 1.3rem;
      margin-bottom: 20px;
      position: relative;
      padding-bottom: 10px;
      color: var(--primary);
    }

    .footer-column h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 40px;
      height: 3px;
      background-color: var(--primary);
    }

    .footer-links {
      list-style: none;
    }

    .footer-links li {
      margin-bottom: 10px;
    }

    .footer-links a {
      color: var(--gray);
      text-decoration: none;
      transition: color 0.3s;
    }

    .footer-links a:hover {
      color: var(--primary);
    }

    .footer-social {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .footer-social a {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      background-color: var(--gray-dark);
      border-radius: 50%;
      color: var(--light);
      transition: all 0.3s;
      text-decoration: none;
    }

    .footer-social a:hover {
      background-color: var(--primary);
      transform: translateY(-3px);
    }

    .copyright {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid var(--gray-dark);
      color: var(--gray);
      font-size: 0.9rem;
      max-width: 1200px;
      margin: 0 auto;
      padding-left: 20px;
      padding-right: 20px;
    }


    /* Responsive Design */
    @media (max-width: 1100px) {
      .nav-menu {
        display: none;
      }

      .mobile-menu {
        display: block;
      }
    }

    @media (max-width: 992px) {
      .hero-title {
        font-size: 2.5rem;
      }

      .designs-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      }
    }

    @media (max-width: 768px) {
      .hero-title {
        font-size: 2rem;
      }

      .section-title h2 {
        font-size: 2rem;
      }

      .designs-grid {
        grid-template-columns: 1fr;
      }

      .nav-actions {
        display: none;
      }

      .nav-menu {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background-color: var(--dark);
        flex-direction: column;
        padding: 20px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      }

      .nav-menu.active {
        display: flex;
      }

      .nav-menu li {
        margin: 10px 0;
      }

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
      <a href="index.html" class="logo">
        <i class="fas fa-fan logo-icon"></i>
        <div class="logo-text">Air <span>Design</span> Solution</div>
      </a>

      <ul class="nav-menu">
        <li><a href="manualJDS.html">Manual JDS</a></li>
        <li><a href="manualJS.html">Manual JS</a></li>
        <li><a href="radiantDesign.html">Radiant design</a></li>
        <li><a href="rescheck.html">Rescheck</a></li>
        <li><a href="plumbingDesign.html">Plumbing</a></li>
        <li><a href="electrical.html">Electrical</a></li>
        <li><a href="architecture.html" class="active">Architecture</a></li>
        <li><a href="materialTakeoff.html">Material Takeoff</a></li>
      </ul>

      <div class="nav-actions">
        <a href="priceQuote.html" class="price-quote-btn">Price Quote</a>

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

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1 class="hero-title">Architectural Design Portfolio</h1>
      <p class="hero-subtitle">Browse our collection of 100+ professionally designed architectural plans. Find the
        perfect design for your dream home or commercial project.</p>
      <a href="#designs" class="hero-btn">Explore Designs</a>
    </div>
  </section>

  <!-- Design Showcase Section -->
  <section class="designs-section" id="designs">
    <div class="container">
      <div class="section-title">
        <h2>Design Collection</h2>
        <p>Browse our extensive portfolio of architectural designs. Filter by style, size, or budget to find your
          perfect match.</p>
      </div>

      <!-- Filter Controls -->
      <div class="filter-controls">
        <button class="filter-btn active" data-filter="all">All Designs</button>
        <button class="filter-btn" data-filter="modern">Modern</button>
        <button class="filter-btn" data-filter="traditional">Traditional</button>
        <button class="filter-btn" data-filter="contemporary">Contemporary</button>
        <button class="filter-btn" data-filter="farmhouse">Farmhouse</button>
        <button class="filter-btn" data-filter="mediterranean">Mediterranean</button>
        <button class="filter-btn" data-filter="small">Small Homes</button>
        <button class="filter-btn" data-filter="luxury">Luxury</button>
      </div>

      <!-- Designs Grid -->
      <div class="designs-grid" id="designsGrid">
        <!-- Design cards will be populated by JavaScript -->
      </div>

      <!-- See More Button -->
      <div class="see-more-container">
        <button class="see-more-btn" id="seeMoreBtn">Load More Designs</button>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="services-section">
    <div class="container">
      <div class="section-title">
        <h2>Our Architectural Services</h2>
        <p>Beyond pre-designed plans, we offer comprehensive architectural services tailored to your needs</p>
      </div>

      <div class="services-grid">
        <div class="service-card">
          <i class="fas fa-drafting-compass service-icon"></i>
          <h3>Custom Design</h3>
          <p>Work with our architects to create a completely custom design tailored to your specific needs, site, and
            budget.</p>
        </div>

        <div class="service-card">
          <i class="fas fa-cube service-icon"></i>
          <h3>3D Visualization</h3>
          <p>See your project come to life with photorealistic 3D renderings before construction begins.</p>
        </div>

        <div class="service-card">
          <i class="fas fa-file-contract service-icon"></i>
          <h3>Construction Documents</h3>
          <p>Complete set of architectural drawings and specifications needed for permitting and construction.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Price Quote Section -->
  <section class="price-quote-section">
    <div class="container">
      <h2>Price Quote</h2>
      <p>Ready to work with us? Send us your floor plans and we will review them and send you a price quote.</p>
      <a href="priceQuote.html" class="price-quote-btn">Price Quote</a>
    </div>
  </section>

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
            <li><a href="manualJDS.html">Manual JDS Calculations</a></li>
            <li><a href="manualJS.html">Manual J and Manual S</a></li>
            <li><a href="radiantDesign.html">Radiant Design</a></li>
            <li><a href="rescheck.html">Rescheck</a></li>
            <li><a href="plumbingDesign.html">Plumbing Design</a></li>
            <li><a href="electrical.html">Electrical Design</a></li>
            <li><a href="architecture.html">Architectural Design</a></li>
            <li><a href="materialTakeoff.html">Material Takeoff</a></li>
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

  <script>
    // Sample design data - in a real application, this would come from a database
        const designs = [
            {
                id: 1,
                title: "Modern Farmhouse",
                description: "Spacious 4-bedroom design with open concept living and rustic modern aesthetic.",
                price: 1200,
                image: "https://images.unsplash.com/photo-1613490493576-7fde63acd811?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["modern", "farmhouse"],
                features: ["4 Bedrooms", "3 Bathrooms", "Open Floor Plan", "2-Car Garage"],
                badge: "Popular"
            },
            {
                id: 2,
                title: "Contemporary Villa",
                description: "Luxurious 5-bedroom villa with pool, outdoor living spaces, and panoramic views.",
                price: 2500,
                image: "https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["contemporary", "luxury"],
                features: ["5 Bedrooms", "4 Bathrooms", "Pool", "Outdoor Kitchen"],
                badge: "Luxury"
            },
            {
                id: 3,
                title: "Mountain Retreat",
                description: "Cozy 3-bedroom cabin designed for mountain living with large windows and natural materials.",
                price: 900,
                image: "https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["traditional", "small"],
                features: ["3 Bedrooms", "2 Bathrooms", "Fireplace", "Large Deck"],
                badge: null
            },
            {
                id: 4,
                title: "Urban Townhouse",
                description: "3-story townhouse perfect for city living with rooftop terrace and efficient use of space.",
                price: 1500,
                image: "https://images.unsplash.com/photo-1600607687644-c7171b42498b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["contemporary", "small"],
                features: ["3 Stories", "2 Bedrooms", "Rooftop Terrace", "City Views"],
                badge: "Urban"
            },
            {
                id: 5,
                title: "Coastal Cottage",
                description: "Beachside 3-bedroom home with wrap-around porch and ocean views from every room.",
                price: 1100,
                image: "https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["traditional", "small"],
                features: ["3 Bedrooms", "2 Bathrooms", "Wrap-around Porch", "Ocean Views"],
                badge: "Coastal"
            },
            {
                id: 6,
                title: "Minimalist Bungalow",
                description: "2-bedroom home featuring clean lines, open spaces, and sustainable design elements.",
                price: 800,
                image: "https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["modern", "small"],
                features: ["2 Bedrooms", "1 Bathroom", "Open Floor Plan", "Sustainable Materials"],
                badge: "Eco-Friendly"
            },
            {
                id: 7,
                title: "Traditional Colonial",
                description: "Classic 4-bedroom colonial with symmetrical facade and formal living spaces.",
                price: 1300,
                image: "https://images.unsplash.com/photo-1600607688969-a5bfcd646154?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["traditional"],
                features: ["4 Bedrooms", "2.5 Bathrooms", "Formal Dining", "2-Car Garage"],
                badge: "Classic"
            },
            {
                id: 8,
                title: "Modern Mediterranean",
                description: "Stucco exterior, arched windows, and courtyard living in this 4-bedroom home.",
                price: 1700,
                image: "https://images.unsplash.com/photo-1600585154340-96367e0a9915?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["mediterranean", "luxury"],
                features: ["4 Bedrooms", "3 Bathrooms", "Courtyard", "Pool"],
                badge: "Luxury"
            },
            {
                id: 9,
                title: "Rustic Cabin",
                description: "Authentic log cabin with modern amenities, perfect for a weekend getaway.",
                price: 750,
                image: "https://images.unsplash.com/photo-1578683010236-d716f9a3f461?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["traditional", "small"],
                features: ["2 Bedrooms", "1 Bathroom", "Stone Fireplace", "Loft Space"],
                badge: "Rustic"
            },
            {
                id: 10,
                title: "Modern Urban Loft",
                description: "Industrial-inspired loft with high ceilings, exposed brick, and open concept living.",
                price: 1400,
                image: "https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["modern", "contemporary"],
                features: ["Open Concept", "High Ceilings", "Exposed Brick", "Urban Location"],
                badge: "Urban"
            },
            {
                id: 11,
                title: "Lakeside Retreat",
                description: "Waterfront property with expansive decks and large windows to maximize lake views.",
                price: 1900,
                image: "https://images.unsplash.com/photo-1513584684374-8bab748fbf90?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["contemporary", "luxury"],
                features: ["3 Bedrooms", "2 Bathrooms", "Lake Views", "Private Dock"],
                badge: "Waterfront"
            },
            {
                id: 12,
                title: "Desert Modern",
                description: "Low-profile design with earthy materials, perfect for arid climates.",
                price: 1600,
                image: "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80",
                category: ["modern"],
                features: ["3 Bedrooms", "2 Bathrooms", "Desert Landscape", "Solar Ready"],
                badge: "Sustainable"
            }
        ];

        //Here i just Generate more designs to reach 100+
        for (let i = 13; i <= 1000; i++) {
            const categories = ["modern", "traditional", "contemporary", "farmhouse", "mediterranean", "small", "luxury"];
            const badges = ["Popular", "Luxury", "Eco-Friendly", "New", "Best Seller", null, null, null];
            const features = [
                ["3 Bedrooms", "2 Bathrooms", "Open Floor Plan"],
                ["4 Bedrooms", "3 Bathrooms", "2-Car Garage"],
                ["2 Bedrooms", "1 Bathroom", "Compact Design"],
                ["5 Bedrooms", "4 Bathrooms", "Pool", "Outdoor Kitchen"],
                ["3 Bedrooms", "2.5 Bathrooms", "Finished Basement"]
            ];
            
            const randomCategory1 = categories[Math.floor(Math.random() * categories.length)];
            let randomCategory2;
            do {
                randomCategory2 = categories[Math.floor(Math.random() * categories.length)];
            } while (randomCategory2 === randomCategory1);
            
            designs.push({
                id: i,
                title: `Design ${i}: ${randomCategory1.charAt(0).toUpperCase() + randomCategory1.slice(1)} Home`,
                description: `Beautiful ${randomCategory1} style home with modern amenities and efficient layout. Perfect for families or individuals looking for comfort and style.`,
                price: Math.floor(Math.random() * 2000) + 500,
                image: `https://images.unsplash.com/photo-${1500000000000 + i}?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80`,
                category: [randomCategory1, randomCategory2],
                features: features[Math.floor(Math.random() * features.length)],
                badge: badges[Math.floor(Math.random() * badges.length)]
            });
        }

        // DOM Elements
        const designsGrid = document.getElementById('designsGrid');
        const seeMoreBtn = document.getElementById('seeMoreBtn');
        const filterBtns = document.querySelectorAll('.filter-btn');

        // Initial display settings
        let visibleCount = 12;
        let currentFilter = 'all';

        // Function to render designs
        function renderDesigns(filter = 'all', count = visibleCount) {
            designsGrid.innerHTML = '';
            
            const filteredDesigns = filter === 'all' 
                ? designs 
                : designs.filter(design => design.category.includes(filter));
            
            const designsToShow = filteredDesigns.slice(0, count);
            
            designsToShow.forEach(design => {
                const designCard = document.createElement('div');
                designCard.className = 'design-card';
                designCard.setAttribute('data-category', design.category.join(' '));
                
                designCard.innerHTML = `
                    <div class="design-img" style="background-image: url('${design.image}')">
                        ${design.badge ? `<span class="design-badge">${design.badge}</span>` : ''}
                    </div>
                    <div class="design-content">
                        <h3>${design.title}</h3>
                        <p>${design.description}</p>
                        <div class="design-features">
                            ${design.features.map(feature => `<span class="feature-tag">${feature}</span>`).join('')}
                        </div>
                        <div class="design-price">
                            <span class="price-tag">$${design.price}</span>
                            <button class="buy-btn" data-id="${design.id}">Purchase Design</button>
                        </div>
                    </div>
                `;
                
                designsGrid.appendChild(designCard);
            });
            
            // Show/hide see more button
            if (filteredDesigns.length <= count) {
                seeMoreBtn.style.display = 'none';
            } else {
                seeMoreBtn.style.display = 'block';
            }
        }

        // Event Listeners
        seeMoreBtn.addEventListener('click', () => {
            visibleCount += 12;
            renderDesigns(currentFilter, visibleCount);
        });

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active filter button
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                // Reset visible count and update filter
                visibleCount = 12;
                currentFilter = btn.getAttribute('data-filter');
                renderDesigns(currentFilter, visibleCount);
            });
        });

        // Initial render
        renderDesigns();

        // Purchase button functionality
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('buy-btn')) {
                const designId = e.target.getAttribute('data-id');
                const design = designs.find(d => d.id == designId);
                
                // In a real application, this would redirect to a checkout page
                alert(`Added "${design.title}" to cart. Price: $${design.price}`);
            }
        });

        // Mobile Menu Toggle
        const mobileMenu = document.querySelector('.mobile-menu');
            const navMenu = document.querySelector('.nav-menu');

            mobileMenu.addEventListener('click', () => {
                navMenu.classList.toggle('active');
            });

         
                    // Custom Cursor
        const cursor = document.querySelector('.cursor');
        const cursorFollower = document.querySelector('.cursor-follower');

        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            
            setTimeout(() => {
                cursorFollower.style.left = e.clientX + 'px';
                cursorFollower.style.top = e.clientY + 'px';
            }, 100);
        });

        document.addEventListener('mousedown', () => {
            cursor.style.transform = 'translate(-50%, -50%) scale(0.8)';
            cursorFollower.style.transform = 'translate(-50%, -50%) scale(1.2)';
        });

        document.addEventListener('mouseup', () => {
            cursor.style.transform = 'translate(-50%, -50%) scale(1)';
            cursorFollower.style.transform = 'translate(-50%, -50%) scale(1)';
        });

        // Smoke Effect on Click
        document.addEventListener('click', (e) => {
            createSmokeEffect(e.clientX, e.clientY);
        });

        function createSmokeEffect(x, y) {
            const smoke = document.querySelector('.smoke');
            const particles = 15;
            
            for (let i = 0; i < particles; i++) {
                const particle = document.createElement('div');
                particle.classList.add('smoke-particle');
                particle.style.left = x + 'px';
                particle.style.top = y + 'px';
                
                const angle = Math.random() * Math.PI * 2;
                const distance = 30 + Math.random() * 50;
                const size = 3 + Math.random() * 5;
                
                particle.style.width = size + 'px';
                particle.style.height = size + 'px';
                
                smoke.appendChild(particle);
                
                const animation = particle.animate([
                    { transform: `translate(0, 0)`, opacity: 1 },
                    { transform: `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px)`, opacity: 0 }
                ], {
                    duration: 800 + Math.random() * 400,
                    easing: 'cubic-bezier(0.1, 0.8, 0.2, 1)'
                });
                
                animation.onfinish = () => {
                    particle.remove();
                };
            }
        }
  </script>

</body>

</html>