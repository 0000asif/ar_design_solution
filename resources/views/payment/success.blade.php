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

<div class="success-wrapper text-center">
  <div class="success-icon">
    ✅
  </div>
  <h2 class="success-heading">Payment Successful!</h2>
  <p class="success-subtext">Thank you, <strong>{{ $order->first_name }}</strong>. Your transaction has been completed
    successfully.</p>

  <div class="success-details">
    Transaction ID: <strong>{{ $order->transaction_id }}</strong>
  </div>

  <div class="back-home">
    <a href="{{ url('/') }}" class="btn btn-success mt-4">Back to Home</a>
  </div>
</div>
@endsection