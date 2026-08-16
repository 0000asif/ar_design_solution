@php
  $setting = App\Models\Setting::first();
@endphp

@extends('layouts.home')

@push('css')
  <style>
    body {
      background-color: #0b0b0b;
      color: #f5f5f5;
      font-family: 'Poppins', sans-serif;
    }

    .design-detail {
      max-width: 1100px;
      margin: 100px auto;
      background: linear-gradient(145deg, #111, #1b1b1b);
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.6);
      transition: all 0.3s ease-in-out;
    }

    .design-detail:hover {
      box-shadow: 0 0 40px rgba(0, 255, 153, 0.15);
    }

    .design-header {
      position: relative;
      overflow: hidden;
    }

    .design-header img {
      width: 100%;
      height: 500px;
      object-fit: cover;
      transition: transform 0.5s ease;
      border-bottom: 1px solid #222;
    }

    .design-header img:hover {
      transform: scale(1.05);
    }

    .design-badge {
      position: absolute;
      top: 25px;
      left: 25px;
      background: #00ff99;
      color: #000;
      font-size: 14px;
      padding: 8px 14px;
      border-radius: 8px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .design-content {
      padding: 50px 40px;
    }

    .design-title {
      font-size: 2.2rem;
      font-weight: 700;
      color: #fff;
      text-transform: capitalize;
      margin-bottom: 10px;
      letter-spacing: 1px;
    }

    .design-price {
      font-size: 1.8rem;
      color: #0ea5e9;
      font-weight: 700;
      margin-bottom: 25px;
    }

    .design-description {
      color: #cfcfcf;
      line-height: 1.8;
      font-size: 1.05rem;
      margin-bottom: 40px;
      text-align: justify;
    }

    .design-features {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      margin-bottom: 40px;
    }

    .feature-tag {
      background: #1c1c1c;
      border: 1px solid #333;
      color: #ccc;
      padding: 8px 18px;
      border-radius: 25px;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .feature-tag:hover {
      background: #0ea5e9;
      color: #000;
    }

    .btn-area {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      justify-content: flex-start;
    }

    .text-danger {
      color: rgba(179, 11, 11, 0.74);
    }

    .btn {
      padding: 12px 28px;
      border-radius: 8px;
      text-transform: uppercase;
      font-weight: 600;
      font-size: 15px;
      letter-spacing: 1px;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 180px;
      /* ensures uniform width */
      text-align: center;
      text-decoration: none;
    }

    /* Buy Button */
    .btn-buy {
      background: linear-gradient(90deg, #0077ff, #b100cc);
      color: #fff;
      /* changed from black to white */
    }

    .btn-buy:hover {
      background: linear-gradient(90deg, #b100cc, #0077ff);
      transform: translateY(-2px);
    }

    /* Email Button */
    .btn-email {
      background: linear-gradient(45deg, #EA4335, #FBBC05);
      color: #fff;
    }

    .btn-email:hover {
      background: linear-gradient(45deg, #FBBC05, #EA4335);
      transform: translateY(-2px);
    }

    /* WhatsApp Button */
    .btn-whatsapp {
      background: linear-gradient(45deg, #25D366, #128C7E);
      color: #fff;
    }

    .btn-whatsapp:hover {
      background: linear-gradient(45deg, #128C7E, #25D366);
      transform: translateY(-2px);
    }

    /* subtle glow animation */
    .glow {
      box-shadow: 0 0 15px rgba(0, 30, 255, 0.15);
      transition: box-shadow 0.3s ease-in-out;
    }

    .glow:hover {
      box-shadow: 0 0 25px rgba(28, 35, 235, 0.35);
    }

    /* responsive adjustments */
    @media (max-width: 768px) {
      .design-header img {
        height: 300px;
      }

      .design-content {
        padding: 30px 20px;
      }

      .design-title {
        font-size: 1.6rem;
      }
    }
  </style>
@endpush

@section('content')
  <div class="container">
    @if(isset($design))

      {{-- ===== GA4 dataLayer Push (পেজ লোডের সময়) ===== --}}
      <script>
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
          'event': 'view_item',
          'ecommerce': {
            'items': [{
              'item_id': '{{ $design->id }}',
              'item_name': '{{ $design->title }}',
              'price': {{ $design->dis_price }},
              'currency': 'USD'
            }]
          }
        });
      </script>
      {{-- ===== dataLayer Push End ===== --}}

      
      <div class="design-detail card border-0 glow">
        <!-- Header -->
        <div class="design-header">
          <img src="{{ asset($design->image) }}" alt="{{ $design->title }}">
          @if($design->badge)
            <div class="design-badge">
              {{ strtoupper($design->badge) }}
            </div>
          @endif
        </div>

        <!-- Content -->
        <div class="design-content">
          <h1 class="design-title">{{ $design->title }}</h1>
          <p class="design-price">${{ number_format($design->dis_price, 2) }}
            <del class="text-danger">
              {{ number_format($design->price, 2) }}
            </del>
          </p>

          @if($design->description)
            <p class="design-description">
              {!! nl2br($design->description) !!}
            </p>
          @endif

          @if(!empty($design->features))
            <div class="design-features">
              @foreach($design->features as $feature)
                <span class="feature-tag">{{ $feature }}</span>
              @endforeach
            </div>
          @endif

          <div class="btn-area">
            <a href="{{ url('checkout/' . $design->slug) }}" class="price-quote-btn btn">🛒 Buy Now</a>
            <a href="mailto:{{ $setting->email }}?subject=Inquiry about {{ urlencode($design->title) }}"
              class="btn btn-email">📧
              Email Contact</a>
            <a href="https://wa.me/{{ $setting->whatsapp }}?text={{ urlencode('Hello! I’m interested in ' . $design->title . ' design.') }}"
              target="_blank" class="btn btn-whatsapp">💬 WhatsApp</a>
          </div>
        </div>
      </div>
    @else
      <div class="text-center py-5">
        <h3 class="text-light mb-3">Design not found!</h3>
        <a href="{{ url('/') }}" class="btn btn-buy">🏠 Go Back Home</a>
      </div>
    @endif
  </div>
@endsection