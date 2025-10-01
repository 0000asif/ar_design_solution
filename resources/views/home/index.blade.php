@extends('layouts.home')

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">Expert HVAC Design and Load Calculations</h1>
      <p class="hero-description">We offer a variety of fast and reliable services, including Manual J, Manual S,
        Manual D, Radiant design, ERV Design, Rescheck, Florida R405, Title 24, and Material takeoff. Whether you're a
        contractor or a DIY homeowner, we're here to take care of all your HVAC design needs.</p>
      <a href="{{ route('priceQuote') }}" class="hero-btn">Price Quote</a>
    </div>
  </div>
</section>

<!-- Services Section -->
<section class="services">
  <div class="container">
    <div class="section-title">
      <h2>HVAC Design Services</h2>
      <p>Fast and reliable HVAC design services for contractors and DIY homeowners. We've got you covered.</p>
    </div>

    <div class="services-grid">
      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Manual J D S Calculations</h3>
          <p>Load calculations, Equipment selection, and Duct design for your Residential projects.</p>
          <a href="{{ route('manual-jds') }}" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Manual J and Manual S</h3>
          <p>Blockload or Room-by-room Load calculations and Equipment selection tailored to your needs.</p>
          <a href="{{ route('manual-js') }}}}" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1614624532983-1fe21c6fce42?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Radiant Design</h3>
          <p>Radiant floor heat or Snowmelt design for enhanced comfort and energy efficiency.</p>
          <a href="{{ route('radiant-design') }}" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Rescheck</h3>
          <p>Rescheck - Compliance Certificate, determines if your home or addition meets the IECC energy codes.</p>
          <a href="{{ route('rescheck') }}" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1621926656233-26b6ae1457a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Professional Plumbing Design</h3>
          <p>Complete plumbing system design, pipe sizing, and fixture selection for residential and commercial
            buildings.</p>
          <a href="{{ route('plumbing-design') }}" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Electrical System Design</h3>
          <p>Comprehensive electrical design services including load calculations, panel scheduling, and code
            compliance.</p>
          <a href="{{ route('electrical') }}" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Architectural Design Solutions</h3>
          <p>Innovative architectural designs, space planning, and construction documentation for your projects.</p>
          <a href="{{ route('architecture') }}" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1581833971358-2c8b550f87b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Material Takeoff</h3>
          <p>Material takeoff is a detailed list of materials & their quantity, such as pipes and ducts, pertinent to
            HVAC systems.</p>
          <a href="{{ route('materialTakeoff') }}" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="service-card">
        <div class="service-img"
          style="background-image: url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="service-content">
          <h3>Express Delivery</h3>
          <p>Are you in a hurry? We offer express delivery for an extra charge. Reach out to ask us about our
            availability.</p>
          <a href="#" class="service-more">More <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
    </div>

    <div class="accent-text">
      ACCA Compliant HVAC Calculations<br>Servicing all 50 US States
    </div>
  </div>
</section>

<!-- About Section -->
<section class="about">
  <div class="container">
    <div class="about-content">
      <div class="about-text">
        <h2>About us</h2>
        <h3>I'm a Master HVACR license holder with over 20 years of experience in the US HVAC industry, 15 years as an
          HVAC System Designer, and thousands of projects under my belt.</h3>
        <p>Many engineers know how to design a system on paper, but they often overlook the real-world challenges
          installers face, which is where my unique background allows me to provide you with the best of both worlds.
        </p>
        <p>I offer various services, including Manual JS, Manual JDS, Radiant design, ERV/HRV design, Rescheck,
          Florida R405, Title 24, and Material takeoff.</p>
        <p>Whether you're a contractor or a DIY homeowner, I'm here to help you with all your HVAC design needs.</p>
      </div>
      <div class="about-video">
        <div class="video-placeholder">
          <div class="play-button">
            <i class="fas fa-play"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Rush Delivery Section -->
<section class="rush-delivery">
  <div class="container">
    <h2>Are you in a rush?</h2>
    <p>Ask us about our 24h delivery.</p>
  </div>
</section>

<!-- Reviews Section -->
<section class="reviews">
  <div class="container">
    <div class="section-title">
      <h2>Customer Reviews</h2>
      <p>What our clients say about our services</p>
    </div>

    <div class="reviews-carousel">
      <button class="carousel-btn prev-btn"><i class="fas fa-chevron-left"></i></button>
      <button class="carousel-btn next-btn"><i class="fas fa-chevron-right"></i></button>

      <div class="carousel-container">
        <div class="review-card">
          <div class="stars">★★★★★</div>
          <p class="review-text">Bobby is comprehensive and insightful. His response time is extremely timely and
            keeps you up to date on the entire process. He is flexible, thorough, and a real pleasure to work with.
            With so many HVAC companies that don't bother with the manual J/S/D process, Bobby is a diamond in the
            rough for those that have a passion for things being done the RIGHT way.</p>
          <div class="review-author">&lt;MD.Abdur Rahaman&gt;</div>
        </div>

        <div class="review-card">
          <div class="stars">★★★★★</div>
          <p class="review-text">Super knowledgeable and professional!! Very detail oriented to specific requests!!
            Exceeded our expectations by far and delivered EXACTLY what we were asking for! We would highly recommend
            Bobby to anyone willing to tackle this type of project on their own!!</p>
          <div class="review-author">&lt;Vincent&gt;</div>
        </div>

        <div class="review-card">
          <div class="stars">★★★★★</div>
          <p class="review-text">Understanding quality experience and attention to detail. This is a place where you
            wanna be at he knows what he's talking about. He's able to communicate clearly what you need and he's able
            to correct it. A true professional that knows his craft and he knows how to get to work done at a prompt
            time.</p>
          <div class="review-author">&lt;Major&gt;</div>
        </div>

        <div class="review-card">
          <div class="stars">★★★★★</div>
          <p class="review-text">Once again, fantastic work and met my slightly more complex request on the order
            perfectly. Bobby took extra time to explain details and offer experience on interpreting the results. If
            only HVAC contractors would use these services, there'd be a lot less incorrectly sized systems out there.
          </p>
          <div class="review-author">&lt;Jeco&gt;</div>
        </div>

        <div class="review-card">
          <div class="stars">★★★★★</div>
          <p class="review-text">Outstanding service and attention to detail! Bobby provided comprehensive HVAC design
            that exceeded our expectations. The communication was excellent throughout the process, and the final
            deliverable was professional and easy to understand. Highly recommended for anyone needing precise HVAC
            calculations.</p>
          <div class="review-author">&lt;John Deo&gt;</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Articles Section -->
<section class="articles">
  <div class="container">
    <div class="section-title">
      <h2>Articles</h2>
      <p>Learn what are the best HVAC practices and how to build a quality HVAC system with a long lifespan.</p>
    </div>

    <div class="articles-carousel">
      <div class="article-card">
        <div class="article-img"
          style="background-image: url('https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="article-content">
          <h3>Choose the right equipment for your home and your budget</h3>
          <a href="article1.html" class="article-know-more">Know more <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="article-card">
        <div class="article-img"
          style="background-image: url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="article-content">
          <h3>What is the right practice to size equipment, and what to avoid</h3>
          <a href="article2.html" class="article-know-more">Know more <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="article-card">
        <div class="article-img"
          style="background-image: url('https://images.unsplash.com/photo-1614624532983-1fe21c6fce42?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="article-content">
          <h3>What's the best software for Manual J and why ACCA certificate matters</h3>
          <a href="article1.html" class="article-know-more">Know more <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>

      <div class="article-card">
        <div class="article-img"
          style="background-image: url('https://images.unsplash.com/photo-1621926656233-26b6ae1457a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80');">
        </div>
        <div class="article-content">
          <h3>Types of ductwork and why "spider duct" is a bad idea</h3>
          <a href="article2.html" class="article-know-more">Know more <i class="fas fa-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('js')
<script src="{{ asset('home') }}/js/index.js"></script>
@endpush