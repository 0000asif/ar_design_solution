@extends('layouts.home')

@push('css')
  <link rel="stylesheet" href="{{ asset('home') }}/css/rescheck.css">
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
    <div class="hero-bg"></div>
    <div class="hero-content">
      <div class="hero-text">
        <h1 class="hero-title">{{ $hero->title }}</h1>
        <div class="hero-description">
          {!! $hero->description ?? '' !!}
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
      <h2>{{  $pricing->main_price_text }}</h2>
      <p>{{ $pricing->main_price_desc }}</p>
    </div>
  </section>


  <!-- Report Section -->
  <section class="report-section">
    <div class="container">
      <div class="section-title">
        <h2>{{ $pricing->title }}</h2>

        @if($pricing->price)
          <h3>${{ number_format($pricing->price, 2) }} with {{ $pricing->days }} day delivery</h3>

        @endif

      </div>

      <div class="report-content">
        <div class="report-details">
          {!! $pricing->description ?? '' !!}
        </div>

        <div class="report-sample">
          @if($pricing->image)
            <div class="report-sample-img">
              <img src="{{ asset($pricing->image) }}" alt="{{ $pricing->title }} Sample Report">
            </div>
          @endif

          @if($pricing->pdf_file)
            <a href="{{ asset('public/' . $pricing->pdf_file) }}" download class="hero-btn">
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
        <p>{{ $requirement->sub_title }}</p>
      </div>

      <div class="requirements-content">
        <div class="requirements-text">
          {!! $requirement->description ?? '' !!}
        </div>

        <div class="requirements-sample">
          @if($requirement->image)
            <div class="requirements-sample-img">
              <img src="{{ asset($requirement->image) }}" alt="Requirements Drawing">
            </div>
          @endif

          @if($requirement->pdf_file)
            <a href="{{ asset('public/' . $requirement->pdf_file) }}" download class="hero-btn">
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

        @include('home.faqtext')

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
  <script src="{{ asset('home') }}/js/rescheck.js"></script>
@endpush