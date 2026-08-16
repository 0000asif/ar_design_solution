@extends('layouts.home')

@push('css')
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

  .text-danger {
    color: rgba(179, 11, 11, 0.74);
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
    background: #000;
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
    background-color: rgba(0, 0, 0, 0.7);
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
    background-color: rgba(0, 0, 0, 0.8);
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
  {{-- ===== GA4 dataLayer Push ===== --}}
  <script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      'event': 'view_item',
      'ecommerce': {
        'item_list_id': 'service_list',
        'item_list_name': 'HVAC Services',
        
      }
    });
  </script>
  {{-- ===== dataLayer Push End ===== --}}
  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1 class="hero-title">{{ $hero->title }}</h1>
      <p class="hero-subtitle">{!! nl2br($hero->description) !!}</p>
      <a href="#designs" class="hero-btn">{{ $hero->button_text }}</a>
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

        @foreach ($categories as $category)
        <button class="filter-btn" data-filter="{{ Str::slug($category->name) }}">{{ $category->name }}</button>
        @endforeach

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
@endsection


@push('js')
<script>
  // Laravel backend data
    const designs = @json($designs);

    const designsGrid = document.getElementById('designsGrid');
    const seeMoreBtn = document.getElementById('seeMoreBtn');
    const filterBtns = document.querySelectorAll('.filter-btn');

    let visibleCount = 12;
    let currentFilter = 'all';

    // Render function
    function renderDesigns(filter = 'all', count = visibleCount) {
        designsGrid.innerHTML = '';

        const filteredDesigns = filter === 'all'
            ? designs
            : designs.filter(d => d.category?.name?.toLowerCase().includes(filter));

        const designsToShow = filteredDesigns.slice(0, count);

        designsToShow.forEach(design => {
            const card = document.createElement('div');
            card.className = 'col-md-4 col-sm-6';
            card.innerHTML = `
                <div class="design-card">
                    <div class="design-img" style="background-image: url('${"{{ asset('') }}" + design.image}')">
                        ${design.badge ? `<span class="design-badge">${design.badge}</span>` : ''}
                    </div>
                    <div class="design-content">
                        <h3>${design.title}</h3>
                        <p>${design.short_description}</p>
                        <div class="design-features">
                            ${Array.isArray(design.features)
                                ? design.features.map(f => `<span class="feature-tag">${f}</span>`).join('')
                                : ''}
                        </div>
                        <div class="design-price">
                            <del class="text-danger">$${design.price}</del>
                            <span class="price-tag">$${design.dis_price}</span>
                            <button class="buy-btn" data-id="${design.slug}">Purchase</button>
                        </div>
                    </div>
                </div>`;
            designsGrid.appendChild(card);
        });

        seeMoreBtn.style.display = filteredDesigns.length > count ? 'block' : 'none';
    }

    // See More
    seeMoreBtn.addEventListener('click', () => {
        visibleCount += 12;
        renderDesigns(currentFilter, visibleCount);
    });

    // Filters
    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentFilter = btn.dataset.filter;
            visibleCount = 12;
            renderDesigns(currentFilter);
        });
    });

    renderDesigns();

    // Mobile Menu Toggle
    const mobileMenu = document.querySelector('.mobile-menu');
    const navMenu = document.querySelector('.nav-menu');
    
    mobileMenu.addEventListener('click', () => {
    navMenu.classList.toggle('active');
    });
    // Purchase button functionality (redirect to detail page)
    document.addEventListener('click', (e) => {
      if (e.target.classList.contains('buy-btn')) {
        const designId = e.target.getAttribute('data-id');
        const basePath = "{{ url('') }}";
        window.location.href = `${basePath}/design/${designId}`;
      }
    });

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
</script>
@endpush