@extends('layouts.home')

@push('css')
<link rel="stylesheet" href="{{ asset('home') }}/css/manualjs.css">
@endpush

@section('content')

<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">{{ $hero->title }}</h1>
      <div class="hero-description">
        {!! $hero->description ? $hero->description : ''!!}
      </div>
      <a href="#" class="hero-btn">{{ $hero->button_text }}</a>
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
      <h2>{{ $pricing->title }}</h2>
      <p>
        Room by Room calculations are used when you’re adding mini-splits, as in this case, we need to know the
        individual room load and CFM. They can also be used when you plan to add duct design in the future, but you
        haven’t reached this stage yet. While a Room by Room design can be transitioned to a Manual D (Duct design), a
        Blockload Manual JS can’t, as it’s missing the individual room load.
      </p>
      <br>
      <hr>
      <br><br>
      @if($pricing->under_price)
      <h3>Under 2000sqft: ${{ number_format($pricing->under_price, 2) }}</h3>
      @endif

      @if($pricing->over_price)
      <h3>Over 2000sqft: ${{ number_format($pricing->over_price, 2) }}/sqft</h3>
      @endif
    </div>

    <div class="report-content">
      <div class="report-details">
        {!! $pricing->description ?? '' !!}
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img src="{{ asset($pricing->image) }}" alt="Manual JS Sample Report">
        </div>
        <a href="{{asset('public/'.$pricing->pdf_file) }}" download class="hero-btn">{{ $pricing->button_text }}</a>
      </div>
    </div>
  </div>
</section>

<!--Blockload Manual J&S Report Section -->
{{-- <section class="report-section">
  <div class="container">
    <div class="section-title">
      <h2>Blockload Manual J&S</h2>
      <p>
        Block load calculations are perfect for jobs where permits require a Manual J, but you’re only swapping the
        equipment. They make your life simple, and as we don’t have to design the whole house Room by Room, they’re more
        cost-effective.
      </p>
      <br>
      <hr>
      <br><br>
      <h3>Under 2000sqft: $100</h3>
      <h3>Over 2000sqft: $0.05/sqft</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        <h4>Report Includes</h4>
        <ul>
          <li>Manual J (Blockload Load Calculations)</li>
          <li>Manual S (Equipment Selection)</li>
        </ul>

        <p class="note">☆ ACCA Approved Manual JDS<br>
          ☆ ACCA Approved Software "Wrightsoft"<br>
          ☆ Accepted in all 50 US states*</p>

        <p>Please confirm with your Local Municipality what their requirements are.<br>
          A Blockload Manual JS can't be upgraded to Manual D!
          Shorter form available upon request.</p>

        <div class="delivery">
          <h4>Delivery Time</h4>
          <p>3-4 days (depending on the size of the project)<br>
            24h Delivery Available</p>
        </div>

        <div class="extras">
          <h4>Extras</h4>
          <p>Extra System/ Mini split head: $15<br>
            Express Delivery, Rescheck</p>
        </div>
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img
            src="https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Manual JDS Sample Report">
        </div>
        <a href="#" class="hero-btn">Download (Blockload) Sample Report</a>
      </div>
    </div>
  </div>
</section> --}}

<!--Room-by-room design Requirements Section -->
<section class="requirements-section">
  <div class="container">
    <div class="section-title">
      <h2>{{ $requirement->title }}</h2>
      <p>Get familiar with the Requirements.</p>
    </div>

    <div class="requirements-content">
      <div class="requirements-text">
        {!! $requirement->description ?? ''!!}
      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img src="{{ asset($requirement->image) }}" alt="Example Drawing">
        </div>
        <a href="{{asset('public/'. $requirement->pdf_file) }}" download class="hero-btn">
          {{ $requirement->button_text}}</a>
      </div>
    </div>
  </div>
</section>

<!--Blockload design Requirements Section -->
{{-- <section class="requirements-section">
  <div class="container">
    <div class="requirements-content">
      <div class="requirements-text">
        <h3>What information is needed for Manual JS?</h3>
        <h2>Blockload design</h2>
        <h4>Floor plans that include the following information:</h4>
        <ul>
          <li>Measurements (in feet) of all interior walls, including hallways and closets.</li>
          <li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li>
          <li>Room names</li>
          <li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).</li>
          <li>Insulation values of the ceiling, walls, and floors.</li>
          <li>Type of windows and their U value, if known.</li>
          <li>If doing mini splits, please list the areas they would cover and mention if you have a preferred location
            for them.</li>
          <li>Preferred brand of equipment.</li>
        </ul>

        <p>If you don’t have official floor plans, you can always create a hand drawing (as shown on this drawing), but
          I urge you to double-check all measurements, as people often miscalculate the measurements. In this case,
          Graph paper will be your best friend.</p>
        <br>
        <p>If you don’t know something or don’t have a preference, I’ll make an educated guess or give you a
          recommendation.</p>
      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img
            src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Example Drawing">
        </div>
        <a href="#" class="hero-btn">Download Example Drawing (Blockload)</a>
      </div>
    </div>
  </div>
</section> --}}

<!-- FAQ Section -->
<section class="faq-section">
  <div class="container">
    <div class="section-title">
      <h2>Questions & Answers</h2>
      <p>Be informed what's included in the package and the project's requirements</p>
    </div>

    <div class="faq-container">

      @foreach ($faqs as $faq)
      <div class="faq-item">
        <div class="faq-question">{{ $faq->question }}?</div>
        <div class="faq-answer">
          <p>{{$faq->answer}}</p>
        </div>
      </div>
      @endforeach


    </div>
  </div>
</section>

@endsection

@push('js')
<script src="{{ asset('home') }}/js/manualjs.js"></script>
@endpush