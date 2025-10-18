@extends('layouts.home')

@push('css')
<link rel="stylesheet" href="{{ asset('home') }}/css/plumbing_design.css">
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
      @if($hero->button_text)
      <a href="{{ $hero->button_link ?? '#' }}" class="hero-btn">{{ $hero->button_text }}</a>
      @endif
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
      @if($pricing->under_price)
      <h3>Under 2000sqft: ${{ number_format($pricing->under_price, 2) }}</h3>
      @endif
      @if($pricing->over_price)
      <h3>Over 2000sqft: ${{ number_format($pricing->over_price, 2) }}/sqft</h3>
      @endif
    </div>

    <div class="report-content">
      <div class="report-details">
        {!! $pricing->description !!}
      </div>

      <div class="report-sample">
        @if($pricing->image)
        <div class="report-sample-img">
          <img src="{{ asset($pricing->image) }}" alt="{{ $pricing->title }} Sample Report">
        </div>
        @endif

        @if($pricing->pdf_file)
        <a href="{{ asset('public/'.$pricing->pdf_file) }}" download class="hero-btn">
          {{ $pricing->button_text ?? 'Download Sample Report' }}
        </a>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- Requirements Section -->
<section class="requirements-section">
  <div class="container">
    <div class="section-title">
      <h2>{{ $requirement->title }}</h2>
      <p>Get familiar with the Requirements.</p>
    </div>

    <div class="requirements-content">
      <div class="requirements-text">
        {!! $requirement->description !!}
      </div>

      <div class="requirements-sample">
        @if($requirement->image)
        <div class="requirements-sample-img">
          <img src="{{ asset($requirement->image) }}" alt="Requirements Drawing">
        </div>
        @endif

        @if($requirement->pdf_file)
        <a href="{{ asset('public/'.$requirement->pdf_file) }}" download class="hero-btn">
          {{ $requirement->button_text ?? 'Download Requirements' }}
        </a>
        @endif
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
@if($faqs->count())
<section class="faq-section">
  <div class="container">
    <div class="section-title">
      <h2>Questions & Answers</h2>
      <p>Be informed what's included in the package and the project's requirements</p>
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
@endif
@endsection

@push('js')
<script src="{{ asset('home') }}/js/plumbing_design.js"></script>
@endpush