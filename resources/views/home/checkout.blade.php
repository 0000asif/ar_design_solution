@extends('layouts.home')

@push('css')
  <style>
    body {
      background-color: #0b0b0b;
      color: #f5f5f5;
      font-family: 'Poppins', sans-serif;
    }

    .checkout-wrapper {
      max-width: 1100px;
      margin: 100px auto;
      background: linear-gradient(145deg, #111, #1b1b1b);
      border-radius: 18px;
      padding: 50px;
      box-shadow: 0 0 30px rgba(0, 255, 153, 0.1);
    }

    .checkout-header {
      text-align: center;
      margin-bottom: 40px;
    }

    .checkout-header h2 {
      color: #0ea5e9;
      font-weight: 700;
      font-size: 2rem;
    }

    .order-summary {
      background: #151515;
      padding: 25px;
      border-radius: 12px;
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      align-items: center;
      margin-bottom: 40px;
    }

    .order-summary img {
      width: 220px;
      height: 160px;
      border-radius: 12px;
      object-fit: cover;
      border: 1px solid #333;
    }

    .order-info {
      flex: 1;
    }

    .order-info h4 {
      color: #fff;
      font-weight: 600;
      margin-bottom: 10px;
    }

    .order-info p {
      color: #bbb;
      font-size: 15px;
    }

    .order-price {
      font-size: 1.4rem;
      color: #00ff99;
      font-weight: 700;
      margin-top: 10px;
    }

    /* === Checkout Container === */
    .checkout-container {
      max-width: 700px;
      margin: 50px auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 5px 30px rgba(0, 0, 0, 0.08);
      font-family: "Segoe UI", Tahoma, sans-serif;
    }

    .checkout-title {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 5px;
    }

    .checkout-subtitle {
      font-size: 15px;
      color: #666;
      margin-bottom: 25px;
    }

    /* === Form Section === */
    .form-section {
      margin-bottom: 35px;
    }

    .section-title {
      font-size: 1.2rem;
      font-weight: 600;
      margin-bottom: 15px;
      color: #cfcdcd;
    }

    /* === Form Fields === */
    .row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      font-size: 14px;
      color: #cdcdcd;
      margin-bottom: 6px;
    }

    .required {
      color: red;
    }

    .form-input {
      padding: 12px 14px;
      border: 1px solid #d0cfd2;
      border-radius: 6px;
      font-size: 15px;
      transition: all 0.3s ease;
      background: #bbbbbb;
      color: #000;
    }

    .form-input:focus {
      border-color: #007bff;
      box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
      outline: none;
    }

    /* === Payment Methods === */
    .payment-methods {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .payment-option {
      display: flex;
      align-items: center;
      padding: 14px;
      background: #f9f9f9;
      border: 1px solid #ddd;
      border-radius: 8px;
      cursor: pointer;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .payment-option input[type="radio"] {
      margin-right: 10px;
    }

    .payment-option:hover {
      background: #eef5ff;
      border-color: #007bff;
    }

    .payment-option input[type="radio"]:checked+span {
      font-weight: 600;
      color: #007bff;
    }

    /* === Buttons === */
    .checkout-buttons {
      display: flex;
      justify-content: flex-end;
      gap: 15px;
    }

    .btn-back,
    .btn-submit {
      padding: 12px 24px;
      font-size: 15px;
      font-weight: 600;
      text-transform: uppercase;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .btn-back {
      background: #eee;
      color: #333;
    }

    .btn-back:hover {
      background: #ddd;
    }

    .btn-submit {
      background: linear-gradient(90deg, #0077ff, #b100cc);
      color: #fff;
    }

    .btn-submit:hover {
      background: linear-gradient(90deg, #b100cc, #0077ff);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 119, 255, 0.3);
    }

    /* === Responsive === */
    @media (max-width: 600px) {
      .row {
        grid-template-columns: 1fr;
      }

      .checkout-container {
        padding: 20px;
      }
    }

    .payment-methods {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
    }

    .payment-option {
      flex: 1;
      background: #1b1b1b;
      border: 1px solid #333;
      color: #ccc;
      text-align: center;
      padding: 15px;
      border-radius: 8px;
      cursor: pointer;
      transition: 0.3s;
    }

    .payment-option:hover {
      border-color: #00ff99;
      color: #00ff99;
    }

    .btn-submit {
      background: linear-gradient(90deg, #00ff99, #00cc7a);
      color: #000;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      padding: 14px 30px;
      border-radius: 8px;
      border: none;
      transition: all 0.3s;
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      background: linear-gradient(90deg, #00cc7a, #00ff99);
    }

    .btn-back {
      background: #222;
      color: #ccc;
      font-weight: 600;
      text-transform: uppercase;
      padding: 14px 30px;
      border-radius: 8px;
      border: none;
      transition: 0.3s;
    }

    .btn-back:hover {
      background: #333;
      color: #0ea5e9;
    }

    @media (max-width: 768px) {
      .checkout-wrapper {
        padding: 30px 20px;
      }

      .order-summary {
        flex-direction: column;
        text-align: center;
      }

      .order-summary img {
        width: 100%;
      }

      .btn-submit {
        background: linear-gradient(90deg, #00ff99, #00cc7a);
        color: #000;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0px;
        padding: 14px 15px;
        border-radius: 8px;
        border: none;
        transition: all 0.3s;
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
          'event': 'begin_checkout',
          'ecommerce': {
            'currency': 'USD',
            'value': {{ $design->dis_price }},
            'items': [{
              'item_id': '{{ $design->id }}',
              'item_name': '{{ $design->title }}',
              'price': {{ $design->dis_price }},
              'quantity': 1
            }]
          }
        });
      </script>
      {{-- ===== dataLayer Push End ===== --}}


      <div class="checkout-wrapper">
        <div class="checkout-header">
          <h2>Checkout - {{ $design->title }}</h2>
          <p class="text-muted">Complete your order securely below</p>
        </div>

        <!-- Order Summary -->
        <div class="order-summary">
          <img src="{{ asset($design->image) }}" alt="{{ $design->title }}">
          <div class="order-info">
            <h4>{{ $design->title }}</h4>
            <p>{{ $design->short_description }}</p>
            <p class="order-price">${{ number_format($design->dis_price, 2) }}</p>
          </div>
        </div>

        <form action="{{ route('order.initiate') }}" method="POST" class="checkout-form">
          @csrf

          <input type="hidden" name="design_id" value="{{ $design->id }}">
          <input type="hidden" name="amount" value="{{ $design->dis_price }}">
          <!-- Customer Info -->
          <div class="form-section">
            <h5 class="section-title">Customer Information</h5>
            <div class="row">
              <div class="form-group">
                <label>Full Name <span class="required">*</span></label>
                <input type="text" name="name" class="form-input" required>
              </div>
              <div class="form-group">
                <label>Email Address <span class="required">*</span></label>
                <input type="email" name="email" class="form-input" required>
              </div>
              <div class="form-group">
                <label>Phone Number <span class="required">*</span></label>
                <input type="text" name="phone" class="form-input" required>
              </div>
              <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" class="form-input">
              </div>
            </div>
          </div>


          <div class="checkout-buttons">
            <a href="{{ url('design/' . $design->slug) }}" class="btn-back">⬅ Back</a>
            <button type="submit" class="price-quote-btn">Confirm Order</button>
          </div>
        </form>
      </div>
    @else
      <div class="text-center py-5">
        <h3 class="text-light mb-3">Design not found!</h3>
        <a href="{{ url('/') }}" class="btn-back">🏠 Go Back Home</a>
      </div>
    @endif
  </div>
@endsection

{{-- আপনার checkout.blade.php-তে script সেকশনে --}}
@push('js')
  <script>
    document.querySelector('.checkout-form').addEventListener('submit', function (e) {
      // ===== GA4 dataLayer Push (ফর্ম সাবমিটের সময়) =====
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        'event': 'add_payment_info',
        'ecommerce': {
          'currency': 'USD',
          'value': {{ $design->dis_price ?? 0 }},
          'payment_type': 'SSLCommerz',
          'items': [{
            'item_id': '{{ $design->id ?? '' }}',
            'item_name': '{{ $design->title ?? '' }}',
            'price': {{ $design->dis_price ?? 0 }},
            'quantity': 1
          }]
        }
      });
      // ===== dataLayer Push End =====

      // ফর্ম সাবমিট হতে দিন (আপনার ফর্মের ডিফল্ট behaviour)
      // যদি AJAX-এ সাবমিট করেন, তাহলে এখানে fetch কল দিন
    });
  </script>
@endpush