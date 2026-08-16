@extends('layouts.home')

@section('content')
  <style>
    .success-wrapper {
      padding: 60px 20px;
      background: #f0fff5;
      border-radius: 10px;
      max-width: 600px;
      margin: 50px auto;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .success-icon {
      font-size: 70px;
      color: #28a745;
      margin-bottom: 20px;
    }

    .success-heading {
      font-size: 30px;
      color: #333;
      margin-bottom: 10px;
    }

    .success-subtext {
      font-size: 18px;
      color: #555;
      margin-bottom: 30px;
    }

    .success-details {
      background: #fff;
      padding: 15px;
      border-radius: 8px;
      border: 1px solid #d4edda;
      color: #155724;
      font-weight: 500;
    }

    .back-home {
      margin-top: 30px;
    }

    .back-home a {
      text-decoration: none;
    }
  </style>

  <script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      'event': 'purchase',
      'ecommerce': {
        'transaction_id': '{{ $order->transaction_id }}',
        'value': {{ $order->amount ?? 0 }},
        'tax': 0,
        'shipping': 0,
        'currency': 'USD',
        'items': [
          {
            'item_id': '{{ $order->design_id ?? '' }}',
            'item_name': '{{ $order->design->title ?? 'HVAC Design Service' }}',
            'price': {{ $order->amount ?? 0 }},
            'quantity': 1
          }
        ]
      }
    });

    // ===== Meta Pixel Purchase Event (ঐচ্ছিক) =====
    // Meta Pixel-এর জন্যও ইভেন্ট পাঠাতে চাইলে:
    fbq('track', 'Purchase', {
      value: {{ $order->amount ?? 0 }},
      currency: 'USD',
      transaction_id: '{{ $order->transaction_id }}'
    });
  </script>


  <div class="success-wrapper text-center">
    <div class="success-icon">
      ✅
    </div>
    <h2 class="success-heading">Payment Successful!</h2>
    <p class="success-subtext">Thank you, <strong>{{ $order->name }}</strong>. Your transaction has been completed
      successfully.</p>

    <div class="success-details">
      Transaction ID: <strong>{{ $order->transaction_id }}</strong>
    </div>

    <div class="back-home">
      <a href="{{ url('/') }}" class="btn btn-success mt-4">Back to Home</a>
    </div>
  </div>
@endsection