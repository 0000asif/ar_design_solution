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

      @foreach ($services as $service)
      <div class="service-card">
        <div class="service-img" style="background-image: url('{{ $service->image }}');">
        </div>
        <div class="service-content">
          <h3>{{ $service->name }}</h3>
          <p>{{ \Illuminate\Support\Str::words($service->description, 10) }}</p>

          @php
          // Map stored types to route names
          $typeToRoute = [
          'jds' => 'manual-jds',
          'js' => 'manual-js',
          'radiant' => 'radiant-design',
          'rescheck' => 'rescheck',
          'plumbing' => 'plumbing-design',
          'electrical' => 'electrical',
          'architecture' => 'architecture',
          'material' => 'materialTakeoff',
          ];

          // Get the route name based on the stored type
          $routeName = $typeToRoute[$service->type] ?? null;
          @endphp

          @if ($routeName)
          <a href="{{ route($routeName) }}" class="service-more">More <i class="fas fa-arrow-right"></i>
          </a>
          @endif

          {{-- @php
          $routeName = $service->type;
          @endphp
          <a href="{{ route($routeName) }}" class="service-more">More <i class="fas fa-arrow-right"></i></a> --}}
        </div>
      </div>
      @endforeach

    </div>

    <div class="accent-text">
      ACCA Compliant HVAC Calculations<br>Servicing all 50 US States
    </div>
  </div>
</section>

@php
// Extract YouTube video ID from URL
function getYoutubeVideoId($url) {
if (!$url) return null;
preg_match("/(?:https?:\/\/)?(?:www\.)?youtu(?:\.be\/|be\.com\/watch\?v=)([^\s&]+)/", $url, $matches);
return $matches[1] ?? null;
}

$videoId = getYoutubeVideoId($setting->video_link);
@endphp

@if ($videoId)
<!-- About Section -->
<section class="about">
  <div class="container">
    <div class="about-content">

      <!-- Left: About Text -->
      <div class="about-text">
        <h2>About us</h2>
        {!! $setting->about_site !!}
      </div>

      <!-- Right: Video Placeholder -->
      <div class="about-video">
        <div class="video-placeholder" data-video-id="{{ $videoId }}">
          <div class="play-button">
            <i class="fas fa-play"></i>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
@endif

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


        @foreach ($reviews as $review)
        <div class="review-card">
          <div class="stars">
            @for ($i = 0; $i < $review->star; $i++)
              ★
              @endfor
          </div>
          <p class="review-text">{{$review->review}}</p>
          <div class="review-author">&lt;{{ $review->name }}&gt;</div>
        </div>
        @endforeach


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
      @foreach ($blogs as $blog)
      <div class="article-card">
        <div class="article-img" style="background-image: url('{{ $blog->image }}');">
        </div>
        <div class="article-content">
          <h3>{{ $blog->title }}</h3>
          <a href="{{ route('single-blog',$blog->slug) }}" class="article-know-more">Show more <i
              class="fas fa-arrow-right"></i></a>
        </div>
      </div>
      @endforeach


    </div>
  </div>
</section>

@endsection

@push('js')
<script src="{{ asset('home') }}/js/index.js"></script>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    const placeholder = document.querySelector('.video-placeholder');
    const videoId = placeholder.getAttribute('data-video-id');

     const playBtn = placeholder.querySelector('.play-button');
    playBtn.addEventListener('click', function () {
      placeholder.innerHTML = `<iframe width="100%" height="100%" src="https://www.youtube.com/embed/${videoId}?autoplay=1" title="Video"
        frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
      </iframe>`;
    });
  });
</script>
@endpush