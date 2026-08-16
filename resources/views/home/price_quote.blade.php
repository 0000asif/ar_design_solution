@extends('layouts.home')

@push('js')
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
      --gray: #ffffff;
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
      min-height: 40vh;
      display: flex;
      align-items: center;
      position: relative;
      overflow: hidden;
      padding: 40px 0;
    }

    .hero-bg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') no-repeat center center;
      background-size: cover;
      opacity: 0.15;
      z-index: -1;
    }

    .hero-content {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      width: 100%;
    }

    .hero-text {
      max-width: 900px;
      text-align: center;
      margin: 0 auto;
    }

    .hero-title {
      font-size: 2.5rem;
      margin-bottom: 15px;
      line-height: 1.2;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      animation: textGlow 3s infinite alternate;
    }

    @keyframes textGlow {
      from {
        text-shadow: 0 0 10px rgba(14, 165, 233, 0.5);
      }

      to {
        text-shadow: 0 0 20px rgba(14, 165, 233, 0.8), 0 0 30px rgba(14, 165, 233, 0.6);
      }
    }

    .hero-description {
      font-size: 1.1rem;
      margin-bottom: 20px;
      color: var(--gray);
    }

    /* Quote Section */
    .quote-section {
      padding: 60px 0;
      background-color: rgba(0, 0, 0, 0.7);
    }

    .quote-container {
      display: flex;
      gap: 40px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .quote-form {
      flex: 1;
      background: linear-gradient(145deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%);
      border-radius: 15px;
      padding: 30px;
      border: 1px solid rgba(51, 65, 85, 0.3);
    }

    .quote-summary {
      flex: 1;
      background: linear-gradient(145deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%);
      border-radius: 15px;
      padding: 30px;
      border: 1px solid rgba(51, 65, 85, 0.3);
      position: sticky;
      top: 100px;
      height: fit-content;
    }

    .section-title {
      text-align: center;
      margin-bottom: 30px;
    }

    .section-title h2 {
      font-size: 2rem;
      margin-bottom: 10px;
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
    }

    .form-step {
      margin-bottom: 30px;
    }

    .form-step h3 {
      color: var(--primary);
      margin-bottom: 15px;
      font-size: 1.3rem;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-row {
      display: flex;
      gap: 15px;
    }

    .form-row .form-group {
      flex: 1;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: var(--light);
    }

    input[type="text"],
    input[type="email"],
    input[type="number"],
    textarea,
    select {
      width: 100%;
      padding: 12px 15px;
      border-radius: 8px;
      border: 1px solid var(--gray-dark);
      background-color: rgba(15, 23, 42, 0.7);
      color: var(--light);
      font-size: 1rem;
      transition: all 0.3s;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="number"]:focus,
    textarea:focus,
    select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 2px rgba(14, 165, 233, 0.2);
    }

    textarea {
      min-height: 100px;
      resize: vertical;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 15px;
      margin-bottom: 20px;
    }

    .service-checkbox {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px;
      border-radius: 8px;
      background: rgba(15, 23, 42, 0.5);
      border: 1px solid var(--gray-dark);
      transition: all 0.3s;
      cursor: pointer;
    }

    .service-checkbox:hover {
      border-color: var(--primary);
    }

    .service-checkbox input {
      margin: 0;
    }

    .file-upload {
      border: 2px dashed var(--gray);
      border-radius: 8px;
      padding: 30px;
      text-align: center;
      transition: all 0.3s;
      margin-bottom: 20px;
    }

    .file-upload:hover {
      border-color: var(--primary);
    }

    .file-upload i {
      font-size: 2rem;
      color: var(--gray);
      margin-bottom: 10px;
    }

    .file-upload p {
      color: var(--gray);
      margin-bottom: 15px;
    }

    .file-input {
      display: none;
    }

    .file-label {
      background: var(--primary);
      color: var(--darker);
      padding: 10px 20px;
      border-radius: 30px;
      font-weight: 600;
      cursor: pointer;
      display: inline-block;
      transition: all 0.3s;
    }

    .file-label:hover {
      background: var(--primary-light);
    }

    .file-name {
      margin-top: 10px;
      color: var(--teal);
      font-size: 0.9rem;
    }

    .summary-item {
      display: flex;
      justify-content: space-between;
      margin-bottom: 15px;
      padding-bottom: 15px;
      border-bottom: 1px solid rgba(51, 65, 85, 0.5);
    }

    .summary-total {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 2px solid var(--primary);
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--primary);
    }

    .payment-btn {
      background: linear-gradient(135deg, var(--teal) 0%, var(--teal-light) 100%);
      color: var(--darker);
      padding: 15px 30px;
      border-radius: 30px;
      font-weight: 600;
      text-decoration: none;
      display: block;
      text-align: center;
      margin-top: 30px;
      transition: all 0.3s;
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
      position: relative;
      overflow: hidden;
    }

    .payment-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .payment-btn:hover::before {
      left: 100%;
    }

    .payment-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    .payment-btn:disabled {
      background: var(--gray);
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .payment-btn:disabled:hover {
      transform: none;
      box-shadow: none;
    }

    .payment-btn:disabled::before {
      display: none;
    }

    .stripe-badge {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-top: 15px;
      color: var(--gray);
      font-size: 0.9rem;
    }

    .stripe-badge i {
      color: #635bff;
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
      .quote-container {
        flex-direction: column;
      }

      .hero-title {
        font-size: 2rem;
      }

      .quote-summary {
        position: static;
      }
    }

    /* Pricing Section */
    .pricing-reminder {
      padding: 60px 0;
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
      text-align: center;
    }

    .pricing-reminder h2 {
      font-size: 2.5rem;
      margin-bottom: 15px;
      color: var(--primary);
    }

    .pricing-reminder p {
      font-size: 1.2rem;
      color: var(--gray);
      max-width: 700px;
      margin: 0 auto;
    }

    @media (max-width: 768px) {
      .hero-title {
        font-size: 1.8rem;
      }

      .section-title h2 {
        font-size: 1.8rem;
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

      .form-row {
        flex-direction: column;
        gap: 0;
      }

      .services-grid {
        grid-template-columns: 1fr;
      }
    }

    .loader-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      display: none;
      /* hidden by default */
      justify-content: center;
      align-items: center;
      flex-direction: column;
      z-index: 9999;
    }

    .loader {
      border: 5px solid #f3f3f3;
      border-top: 5px solid #3498db;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      animation: spin 1s linear infinite;
      margin-bottom: 15px;
    }

    @keyframes spin {
      0% {
        transform: rotate(0deg);
      }

      100% {
        transform: rotate(360deg);
      }
    }

    .loader-overlay p {
      color: #fff;
      font-size: 18px;
      font-family: Arial, sans-serif;
    }
  </style>
@endpush

@section('content')

  @php
    $pricetext = App\Models\PricePage::first();
  @endphp

  <div id="loader" class="loader-overlay">
    <div class="loader"></div>
    <p>Processing your payment...</p>
  </div>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
      <div class="hero-text">
        <h1 class="hero-title">{{ $pricetext->hero_title }}</h1>
        <p class="hero-description">{{$pricetext->hero_desc}}</p>
      </div>
    </div>
  </section>

  <!-- Pricing Reminder Section -->
  <section class="pricing-reminder">
    <div class="container">
      <h2>{{ $pricetext->pricing_title }}</h2>
      <p>{{ $pricetext->pricing_subtitle
          }}</p>
    </div>
  </section>

  <!-- Quote Section -->
  <section class="quote-section">
    <div class="container">
      <div class="section-title">
        <h2>{{ $pricetext->project_details_text }}</h2>
        <p>{{ $pricetext->project_details_subtitle	 }}</p>
      </div>

      <div class="quote-container">
        <div class="quote-form">
          <form id="quoteForm">
            <div class="form-step">
              <h3>Contact Information</h3>

              <div class="form-row">
                <div class="form-group">
                  <label for="firstName">First Name *</label>
                  <input type="text" id="firstName" name="firstName" required>
                </div>
                <div class="form-group">
                  <label for="lastName">Last Name *</label>
                  <input type="text" id="lastName" name="lastName" required>
                </div>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="email">Email Address *</label>
                  <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                  <label for="phone">Phone Number *</label>
                  <input type="number" id="phone" name="phone" required>
                </div>
              </div>

              <div class="form-group">
                <label for="address">Project Address *</label>
                <textarea id="address" name="address" placeholder="Full street address, city, state, and zip code"
                  required></textarea>
              </div>
            </div>

            <div class="form-step">
              <h3>Project Requirements</h3>

              <div class="form-group">
                <label for="squareFootage">Total Area Square Footage *</label>
                <input type="number" id="squareFootage" name="squareFootage" min="0" required>
              </div>

              <div class="form-group">
                <label>Select Required Services *</label>
                <div class="services-grid">

                  @foreach ($pricings as $pricing)
                    <label class="service-checkbox">
                      <input type="checkbox" name="services" value="{{ $pricing->title }}"
                        data-price="{{ $pricing->price }}" data-price-per-sqft="0.08">
                      <span>{{ $pricing->title }}</span>
                    </label>
                  @endforeach


                </div>
              </div>

              <div class="form-group">
                <label for="projectDescription">Project Description (Optional)</label>
                <textarea id="projectDescription" name="projectDescription"
                  placeholder="Tell us more about your project, special requirements, or any specific concerns..."></textarea>
              </div>
            </div>

            <div class="form-step">
              <h3>Upload Project Files</h3>

              <div class="form-group">
                <label>Upload Floor Plan Drawing *</label>
                <div class="file-upload">
                  <i class="fas fa-cloud-upload-alt"></i>
                  <p>Please upload your floor plans with measurements of all interior walls, windows,
                    doors, and other relevant details.</p>
                  <input type="file" id="fileInput" name="floor_plan" class="file-input"
                    accept=".pdf,.jpg,.jpeg,.png,.dwg" required>
                  <label for="fileInput" class="file-label">Choose File</label>
                  <div class="file-name" id="fileName">No file chosen</div>
                </div>
              </div>

              <div class="form-group">
                <label>Additional Files (Optional)</label>
                <div class="file-upload">
                  <i class="fas fa-cloud-upload-alt"></i>
                  <p>You can upload additional files like site plans, elevation drawings, or
                    specifications.</p>
                  <input type="file" name="others" id="additionalFiles" class="file-input"
                    accept=".pdf,.jpg,.jpeg,.png,.dwg" multiple>
                  <label for="additionalFiles" class="file-label">Choose Files</label>
                  <div class="file-name" id="additionalFileName">No files chosen</div>
                </div>
              </div>
            </div>

            <button type="submit" class="payment-btn" id="submitBtn" disabled>
              <i class="fas fa-lock"></i> Proceed to Secure Payment
            </button>

            <div class="payment-info">
              <i class="fas fa-shield-alt"></i>
              <span>Your information is secure. We use industry-standard encryption to protect your
                data.</span>
            </div>
          </form>
        </div>

        <div class="quote-summary">
          <h3>Order Summary</h3>
          <div id="summaryContent">
            <p>Select services to see order details</p>
          </div>
          <div class="summary-total">
            <span>Total:</span>
            <span id="totalPrice">$0.00</span>
          </div>

          <div class="payment-info">
            <i class="fas fa-credit-card"></i>
            <span>We accept all major credit cards and secure payments via Online</span>
          </div>
        </div>
      </div>
    </div>
  </section>

@endsection

@push('js')
  <script>
    // === Optional Fancy Cursor / Smoke Effects ===
    const cursor = document.querySelector('.cursor');
    const follower = document.querySelector('.cursor-follower');
    document.addEventListener('mousemove', e => {
      cursor.style.left = e.clientX + 'px';
      cursor.style.top = e.clientY + 'px';
      setTimeout(() => {
        follower.style.left = e.clientX + 'px';
        follower.style.top = e.clientY + 'px';
      }, 100);
    });



    // Price Quote Calculator
    document.addEventListener('DOMContentLoaded', function () {
      const serviceCheckboxes = document.querySelectorAll('input[name="services"]');
      const squareFootageInput = document.getElementById('squareFootage');
      const summaryContent = document.getElementById('summaryContent');
      const totalPriceElement = document.getElementById('totalPrice');
      const paymentBtn = document.getElementById('paymentBtn');
      const submitBtn = document.getElementById('submitBtn');
      const fileInput = document.getElementById('fileInput');
      const fileName = document.getElementById('fileName');
      const additionalFiles = document.getElementById('additionalFiles');
      const additionalFileName = document.getElementById('additionalFileName');
      const quoteForm = document.getElementById('quoteForm');

      let totalPrice = 0;
      let selectedServices = [];

      // File upload handler
      fileInput.addEventListener('change', function () {
        if (this.files.length > 0) {
          fileName.textContent = this.files[0].name;
        } else {
          fileName.textContent = 'No file chosen';
        }
        updateSubmitButton();
      });

      // File upload handler
      additionalFiles.addEventListener('change', function () {
        if (this.files.length > 0) {
          additionalFileName.textContent = this.files[0].name;
        } else {
          additionalFileName.textContent = 'No file chosen';
        }
        updateSubmitButton();
      });

      // Service selection handler
      serviceCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updatePrice);
      });

      // Square footage change handler
      squareFootageInput.addEventListener('input', updatePrice);

      // Form validation
      quoteForm.addEventListener('input', updateSubmitButton);

      function updatePrice() {
        totalPrice = 0;
        selectedServices = [];
        const squareFootage = parseInt(squareFootageInput.value) || 0;

        // Calculate price for each selected service
        serviceCheckboxes.forEach(checkbox => {
          if (checkbox.checked) {
            const serviceName = checkbox.parentElement.querySelector('span').textContent;
            const basePrice = parseFloat(checkbox.getAttribute('data-price')) || 0;
            const pricePerSqft = parseFloat(checkbox.getAttribute('data-price-per-sqft')) || 0;

            let servicePrice = basePrice;

            // Calculate price for services that charge per square foot
            if (pricePerSqft > 0 && squareFootage > 0) {
              if (checkbox.value === 'manual-jds' || checkbox.value === 'manual-js-room' || checkbox.value === 'manual-js-blockload') {
                // Special pricing for Manual J services
                if (squareFootage <= 2000) {
                  servicePrice = basePrice;
                } else {
                  servicePrice = basePrice + (squareFootage - 2000) * pricePerSqft;
                }
              } else {
                // Standard per square foot pricing
                servicePrice = squareFootage * pricePerSqft;
              }
            }

            selectedServices.push({
              name: serviceName,
              price: servicePrice
            });

            totalPrice += servicePrice;
          }
        });

        // Update the summary display
        updateSummaryDisplay();

        // Update the payment button state
        updatePaymentButton();
      }

      function updateSummaryDisplay() {
        if (selectedServices.length === 0) {
          summaryContent.innerHTML = '<p>Select services to see pricing</p>';
          totalPriceElement.textContent = '$0.00';
          return;
        }

        let html = '';
        selectedServices.forEach(service => {
          html += `
                                    <div class="summary-item">
                                        <span>${service.name}</span>
                                        <span>$${service.price.toFixed(2)}</span>
                                    </div>
                                `;
        });

        summaryContent.innerHTML = html;
        totalPriceElement.textContent = `$${totalPrice.toFixed(2)}`;
      }

      function updatePaymentButton() {
        if (totalPrice > 0) {
          paymentBtn.disabled = false;
        } else {
          paymentBtn.disabled = true;
        }
      }

      function updateSubmitButton() {
        const firstName = document.getElementById('firstName').value;
        const lastName = document.getElementById('lastName').value;
        const email = document.getElementById('email').value;
        const address = document.getElementById('address').value;
        const squareFootage = document.getElementById('squareFootage').value;
        const file = fileInput.files.length > 0;
        const servicesSelected = selectedServices.length > 0;

        if (firstName && lastName && email && address && squareFootage && file && servicesSelected) {
          submitBtn.disabled = false;
        } else {
          submitBtn.disabled = true;
        }
      }

      submitBtn.addEventListener('click', function (e) {
        e.preventDefault();

        // ===== GA4 dataLayer Push =====
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
          'event': 'generate_lead',
          'lead_source': 'price_quote_form',
          'selected_services': selectedServices.map(s => s.name).join(', '),
          'total_price': totalPrice,
          'currency': 'USD',
          'square_footage': parseInt(document.getElementById('squareFootage').value) || 0,
          'form_data': {
            'first_name': document.getElementById('firstName').value,
            'last_name': document.getElementById('lastName').value,
            'email': document.getElementById('email').value,
            'phone': document.getElementById('phone').value
          }
        });
        // ===== dataLayer Push End =====

        // Show loader
        document.getElementById('loader').style.display = 'flex';

        const formData = new FormData(quoteForm);
        const services = [];
        document.querySelectorAll('input[name="services"]:checked').forEach(cb => {
          services.push(cb.value);
        });
        formData.append('services[]', services);
        formData.append('amount', totalPrice);

        fetch("{{ url('/payment/initiate') }}", {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: formData
        })
          .then(res => res.json())
          .then(data => {
            // Hide loader
            document.getElementById('loader').style.display = 'none';

            if (data.GatewayPageURL) {
              window.location.href = data.GatewayPageURL;
            } else {
              alert('Failed to connect to payment gateway.');
            }
          })
          .catch(() => {
            // Hide loader on error too
            document.getElementById('loader').style.display = 'none';
            alert('Payment initialization error.');
          });
      });

      // // Form submission
      // submitBtn.addEventListener('click', function (e) {
      // e.preventDefault();

      // const formData = new FormData(quoteForm);
      // const services = [];
      // document.querySelectorAll('input[name="services"]:checked').forEach(cb => {
      // services.push(cb.value);
      // });
      // formData.append('services[]', services);
      // formData.append('amount', totalPrice);

      // fetch("{{ url('/payment/initiate') }}", {
      // method: 'POST',
      // headers: {
      // 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      // },
      // body: formData
      // })
      // .then(res => res.json())
      // .then(data => {
      // if (data.GatewayPageURL) {
      // window.location.href = data.GatewayPageURL; // Redirect to SSLCommerz page
      // } else {
      // alert('Failed to connect to payment gateway.');
      // }
      // })
      // .catch(() => alert('Payment initialization error.'));
      // });

      // Payment button click
      paymentBtn.addEventListener('click', function () {
        if (totalPrice > 0) {
          // For this demo, it'll just show an alert
          alert(`Redirecting to payment gateway for $${totalPrice.toFixed(2)}`);
        }
      });



      // Mobile Menu Toggle
      const mobileMenu = document.querySelector('.mobile-menu');
      const navMenu = document.querySelector('.nav-menu');

      mobileMenu.addEventListener('click', () => {
        navMenu.classList.toggle('active');
      });

      // Scroll Animation
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = 1;
            entry.target.style.transform = 'translateY(0)';
          }
        });
      }, observerOptions);

      // Observe elements for animation
      document.querySelectorAll('.report-details, .requirements-text, .faq-item').forEach(el => {
        el.style.opacity = 0;
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s, transform 0.5s';
        observer.observe(el);
      });
    });
  </script>
@endpush