@extends('layouts.home')

@push('css')
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    cursor: none;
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
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--primary);
    pointer-events: none;
    mix-blend-mode: difference;
    z-index: 9999;
    transition: transform 0.2s;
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
    min-height: 70vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 60px 0;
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
    font-size: 3.5rem;
    margin-bottom: 20px;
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
    font-size: 1.2rem;
    margin-bottom: 30px;
    color: var(--gray);
    text-align: left;
    background: rgba(15, 23, 42, 0.7);
    padding: 30px;
    border-radius: 15px;
    border-left: 4px solid var(--primary);
  }

  .hero-description p {
    margin-bottom: 15px;
  }

  .hero-description ul {
    margin-left: 20px;
    margin-bottom: 15px;
  }

  .hero-description li {
    margin-bottom: 8px;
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
    position: relative;
    overflow: hidden;
  }

  .hero-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
  }

  .hero-btn:hover::before {
    left: 100%;
  }

  .hero-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
    animation: buttonGlow 1.5s infinite alternate;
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

  /* Report Section */
  .report-section {
    padding: 80px 0;
    background-color: rgba(15, 23, 42, 0.7);
  }

  .section-title {
    text-align: center;
    margin-bottom: 60px;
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

  .section-title h3 {
    font-size: 1.8rem;
    color: var(--light);
    margin: 10px 0;
  }

  .report-content {
    display: flex;
    gap: 40px;
    align-items: flex-start;
  }

  .report-details {
    flex: 1;
    background: linear-gradient(145deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%);
    border-radius: 15px;
    padding: 30px;
    border: 1px solid rgba(51, 65, 85, 0.3);
  }

  .report-details h4 {
    color: var(--primary);
    font-size: 1.5rem;
    margin-bottom: 20px;
  }

  .report-details ul {
    margin-left: 20px;
    margin-bottom: 20px;
  }

  .report-details li {
    margin-bottom: 10px;
    color: var(--gray);
  }

  .report-details .note {
    font-style: italic;
    color: var(--teal);
    margin: 15px 0;
  }

  .report-details .delivery {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(51, 65, 85, 0.5);
  }

  .report-details .extras {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(51, 65, 85, 0.5);
  }

  .report-sample {
    flex: 1;
    text-align: center;
  }

  .report-sample-img {
    width: 100%;
    max-width: 400px;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
  }

  .report-sample-img img {
    width: 100%;
    height: auto;
    display: block;
  }

  /* Requirements Section */
  .requirements-section {
    padding: 80px 0;
    background-color: rgba(2, 6, 23, 0.8);
  }

  .requirements-content {
    display: flex;
    gap: 40px;
    align-items: center;
  }

  .requirements-text {
    flex: 1;
    background: linear-gradient(145deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%);
    border-radius: 15px;
    padding: 30px;
    border: 1px solid rgba(51, 65, 85, 0.3);
  }

  .requirements-text h3 {
    color: var(--primary);
    font-size: 1.8rem;
    margin-bottom: 20px;
  }

  .requirements-text h4 {
    color: var(--light);
    font-size: 1.3rem;
    margin: 20px 0 10px;
  }

  .requirements-text ul {
    margin-left: 20px;
    margin-bottom: 20px;
  }

  .requirements-text li {
    margin-bottom: 10px;
    color: var(--gray);
  }

  .requirements-sample {
    flex: 1;
    text-align: center;
  }

  .requirements-sample-img {
    width: 100%;
    max-width: 400px;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
  }

  .requirements-sample-img img {
    width: 100%;
    height: auto;
    display: block;
  }

  /* FAQ Section */
  .faq-section {
    padding: 80px 0;
    background-color: rgba(15, 23, 42, 0.7);
  }

  .faq-container {
    max-width: 900px;
    margin: 0 auto;
  }

  .faq-item {
    background: linear-gradient(145deg, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.5) 100%);
    border-radius: 10px;
    margin-bottom: 20px;
    overflow: hidden;
    border: 1px solid rgba(51, 65, 85, 0.3);
  }

  .faq-question {
    padding: 20px;
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--primary);
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .faq-question::after {
    content: '\f107';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    transition: transform 0.3s;
  }

  .faq-item.active .faq-question::after {
    transform: rotate(180deg);
  }

  .faq-answer {
    padding: 0 20px;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s, padding 0.3s;
  }

  .faq-item.active .faq-answer {
    padding: 0 20px 20px;
    max-height: 1000px;
  }

  .faq-answer p {
    margin-bottom: 15px;
    color: var(--gray);
  }

  .faq-answer ul {
    margin-left: 20px;
    margin-bottom: 15px;
  }

  .faq-answer li {
    margin-bottom: 8px;
    color: var(--gray);
  }

  /* CTA Section */
  .cta-section {
    padding: 80px 0;
    text-align: center;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
  }

  .cta-section h2 {
    font-size: 2.5rem;
    margin-bottom: 20px;
    color: var(--primary);
  }

  .cta-section p {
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

    .report-content,
    .requirements-content {
      flex-direction: column;
    }

    .hero-title {
      font-size: 2.5rem;
    }

    .report-sample,
    .requirements-sample {
      margin-top: 40px;
    }
  }

  @media (max-width: 768px) {
    .hero-title {
      font-size: 2rem;
    }

    .section-title h2 {
      font-size: 2rem;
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
@endpush

@section('content')

<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">{{ $hero->title }}</h1>
      <div class="hero-description">
        {!! $hero->description !!}
      </div>
      <a href="#" class="hero-btn">{{ $hero->button_text }}</a>
    </div>
  </div>
</section>

<!-- Pricing Reminder Section -->
<section class="pricing-reminder">
  <div class="container">
    <h2>Pricing</h2>
    <p>{{ $pricingReminderText ?? 'Our transparent pricing structure caters to homeowners and businesses of all sizes.'
      }}</p>
  </div>
</section>

<!-- Report Section -->
<section class="report-section">
  <div class="container">
    <div class="section-title">
      <h2>{{ $pricing->title }}</h2>
      <h3>${{ number_format($pricing->price, 2) }} with {{ $pricing->delivery_time ?? '2 day' }} delivery</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        {!! $pricing->description !!}
        <div class="delivery">
          <h4>Delivery Time</h4>
          <p>{{ $pricing->delivery_time }}<br>
            {{ $pricing->express_delivery ?? '24h Delivery Available' }}</p>
        </div>
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img src="{{ asset($pricing->image) }}" alt="{{ $pricing->title }} Sample Report">
        </div>
        <a href="{{ asset('public/'.$pricing->pdf_file) }}" download class="hero-btn">{{ $pricing->button_text }}</a>
      </div>
    </div>
  </div>
</section>

<!-- Requirements Section -->
<section class="requirements-section">
  <div class="container">
    <div class="section-title">
      <h2>{{ $requirement->title }}</h2>
      <p>{{ $requirement->subtitle ?? 'Get familiar with the Requirements.' }}</p>
    </div>

    <div class="requirements-content">
      <div class="requirements-text">
        {!! $requirement->description !!}
      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img src="{{ asset($requirement->image) }}" alt="Example Drawing">
        </div>
        <a href="{{ asset('public/'.$requirement->pdf_file) }}" download class="hero-btn">
          {{ $requirement->button_text }}
        </a>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
  <div class="container">
    <div class="section-title">
      <h2>Questions & Answers</h2>
      <p>{{ $faqIntro ?? "Be informed what's included in the package and the project's requirements" }}</p>
    </div>

    <div class="faq-container">
      @foreach ($faqs as $faq)
      <div class="faq-item">
        <div class="faq-question">{{ $faq->question }}</div>
        <div class="faq-answer">
          <p>{{ $faq->answer }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

@endsection

{{-- @section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">Architecture</h1>
      <div class="hero-description">
        <p>Get a Architecture Compliance Certificate for $75 with 2-day guaranteed delivery. Architecture
          determines whether your home or addition meets the IECC energy codes.</p>
        <p><b>Architecture efficiency calculations</b> have emerged as a crucial tool for assessing and
          ensuring compliance with established energy codes. These calculations systematically determine a
          building’s thermal performance by evaluating insulation values, window efficiencies, and overall
          energy consumption. By effectively balancing energy expenditure with sustainability,
          Architecture calculations facilitate architects and builders in making informed decisions that
          enhance energy conservation practices. Understanding the significance and application of these
          calculations is vital, as they play a crucial role in guiding construction practices toward more
          energy-efficient outcomes.</p>
      </div>
      <a href="#" class="hero-btn">Get Your Architecture design</a>
    </div>
  </div>
</section>

<!-- Pricing Reminder Section -->
<section class="pricing-reminder">
  <div class="container">
    <h2>Pricing</h2>
    <p>Our transparent pricing structure caters to homeowners and businesses of all sizes.</p>
  </div>
</section>

<!-- Report Section -->
<section class="report-section">
  <div class="container">
    <div class="section-title">
      <h2>Architecture</h2>
      <h3>$75 with 2 day delivery</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        <h4>Report Includes</h4>
        <ul>
          <li><b>Architecture</b></li>
          <li>Residential Energy Compliance Certificate</li>
          <li>Architecture efficiency calculations</li>
        </ul>

        <p class="note">☆ Using Architecture<br>
          ☆List of states that accept Architecture<a href="">link</a><br>
          ☆ Accepted in all 50 US states*</p>

        <p>*The majority of the United States uses Architecture to show compliance. However, some states
          allow Architecture use by county or jurisdiction rather than statewide, so please confirm with
          your Local Municipality what their requirements are. <br><br>
          *As the only way to create a Architecture is to use the Government website, the delivery time
          may be extended in case their website isdown and they haven’t issued a warning, which is out of
          my control.

        </p>

        <div class="delivery">
          <h4>Delivery Time</h4>
          <p>2 business days<br>
            24h Delivery Available</p>
        </div>
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img
            src="https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Architecture Sample Report">
        </div>
        <a href="#" class="hero-btn">Download Architecture Sample Report</a>
      </div>
    </div>
  </div>
</section>

<!-- Requirements Section -->
<section class="requirements-section">
  <div class="container">
    <div class="section-title">
      <h2>What's needed?</h2>
      <p>Get familiar with the Requirements.</p>
    </div>

    <div class="requirements-content">
      <div class="requirements-text">
        <h3>What information is needed for Architecture?</h3>
        <h4>Floor plans that include the following information:</h4>
        <ul>
          <li>Measurements (in feet) of all interior walls, including hallways and closets.</li>
          <li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li>
          <li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).
          </li>
          <li>Insulation values of the ceiling, walls, and floors.</li>
          <li>Type of windows and their U value, if known.</li>
          <li>IECC year.</li>
        </ul>

        <p>If you don’t have official floor plans, you can always create a hand drawing (as shown on this
          drawing), but I urge you to double-check all measurements, as people often miscalculate the
          measurements. In this case, Graph paper will be your best friend.</p>

      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img
            src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Example Drawing">
        </div>
        <a href="#" class="hero-btn">Download Example Architecture Drawing </a>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
  <div class="container">
    <div class="section-title">
      <h2>Questions & Answers</h2>
      <p>Be informed what's included in the package and the project's requirements</p>
    </div>

    <div class="faq-container">
      <div class="faq-item">
        <div class="faq-question">What’s included in the Architecture package?</div>
        <div class="faq-answer">
          <p>Energy efficiency code compliance certificate. This certificate determines whether newly
            built homes, additions, and alterations meet the requirements of the International Energy
            Conservation Code (IECC) or the National Energy Code.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What information is needed to start?</div>
        <div class="faq-answer">
          <p>A drawing of the house with the size of all exterior walls, dimensions (WxH) of all windows
            and exterior doors, insulation values, address, and a filled price quote form.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What's the delivery time?</div>
        <div class="faq-answer">
          <p>The delivery time is most often 2 days, with the exception of very big projects. Once I
            review your file, I'll send you a price quote, which will include the delivery time, and
            it's guaranteed that I'll deliver on time or early.<br>
            *The delivery time starts from the time the invoice is paid.</p>
        </div>
      </div>
      <div class="faq-item">
        <div class="faq-question">What software do you use?</div>
        <div class="faq-answer">
          <p>I use the ACCA-certified “Wrightsoft” program with the Right-Radiant module. I find it to be
            the most accurate and detailed program on the market.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What’s the difference between Architecture, Electrical, Plumbing, Rescheck
          and Manual J?</div>
        <div class="faq-answer">
          <p>Architecture measures the suitability of your building’s insulation envelope against your
            local climate zone and gives you a pass or fail score. Manual J measures the building
            envelope versus the climate zone and gives you sensible heat gain, latent heat gain, and
            total heat loss.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">Will my building department accept the Architecture forms you send?</div>
        <div class="faq-answer">
          <p>The majority of the United States uses Architecture to show compliance. However, some states
            allow Architecture use by county or jurisdiction rather than statewide, so please confirm
            with your Local Municipality what their requirements are. For a list of states that accept
            Plumbing, click <a href="">Here</a>.</b>
          </p>

        </div>
      </div>
    </div>
  </div>
</section>
@endsection --}}


@push('js')
<script>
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
                    cursor.style.transform = 'scale(0.8)';
                    cursorFollower.style.transform = 'scale(1.2)';
                });
        
                document.addEventListener('mouseup', () => {
                    cursor.style.transform = 'scale(1)';
                    cursorFollower.style.transform = 'scale(1)';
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
        
                // FAQ Accordion
                document.addEventListener('DOMContentLoaded', function () {
                    const faqItems = document.querySelectorAll('.faq-item');
        
                    faqItems.forEach(item => {
                        const question = item.querySelector('.faq-question');
        
                        question.addEventListener('click', () => {
                            // Close all other items
                            faqItems.forEach(otherItem => {
                                if (otherItem !== item) {
                                    otherItem.classList.remove('active');
                                }
                            });
        
                            // Toggle current item
                            item.classList.toggle('active');
                        });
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