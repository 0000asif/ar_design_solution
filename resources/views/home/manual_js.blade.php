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
          <img src="{{ asset('public/'.$pricing->image) }}" alt="Manual JS Sample Report">
        </div>
        <a href="{{asset('public/'.$pricing->pdf_file) }}" download class="hero-btn">{{ $pricing->button_text }}</a>
      </div>
    </div>
  </div>
</section>

<!--Blockload Manual J&S Report Section -->
<section class="report-section">
  <div class="container">
    <div class="section-title">
      <h2>{{ $blockloadprice->title }}</h2>
      <p>
        Block load calculations are perfect for jobs where permits require a Manual J, but you’re only swapping the
        equipment. They make your life simple, and as we don’t have to design the whole house Room by Room, they’re more
        cost-effective.
      </p>
      <br>
      <hr>
      <br><br>
      <h3>Under 2000sqft: ${{ number_format($blockloadprice->under_price, 2) }}</h3>
      <h3>Over 2000sqft: ${{ number_format($blockloadprice->over_price, 2) }}/sqft</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        {!! $blockloadprice->description ?? '' !!}
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img src="{{ asset('public/'. $blockloadprice->image) }}" alt="Manual JDS Sample Report">
        </div>
        <a href="{{asset('public/'.$blockloadprice->pdf_file) }}" download class="hero-btn">{{
          $blockloadprice->button_text
          }}</a>
      </div>
    </div>
  </div>
</section>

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
<section class="requirements-section">
  <div class="container">
    <div class="requirements-content">
      <div class="requirements-text">
        {!! $blockloadrequirement->description ?? ''!!}
      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img src="{{ asset($blockloadrequirement->image) }}" alt="Example Drawing">
        </div><a href="{{asset('public/'. $blockloadrequirement->pdf_file) }}" download class="hero-btn">
          {{ $blockloadrequirement->button_text}}</a>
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