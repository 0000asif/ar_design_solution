@extends('layouts.home')

@section('content')
<style>
  .error-wrapper {
    padding: 60px 20px;
    background: #fff5f5;
    border-radius: 10px;
    max-width: 600px;
    margin: 50px auto;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .error-icon {
    font-size: 70px;
    color: #dc3545;
    margin-bottom: 20px;
  }

  .error-heading {
    font-size: 30px;
    color: #333;
    margin-bottom: 10px;
  }

  .error-subtext {
    font-size: 18px;
    color: #555;
  }

  .back-home {
    margin-top: 30px;
  }

  .back-home a {
    text-decoration: none;
  }
</style>

<div class="error-wrapper text-center">
  <div class="error-icon">
    ❌
  </div>
  <h2 class="error-heading">Payment Failed</h2>
  <p class="error-subtext">Sorry! Your payment could not be completed.</p>

  <div class="back-home">
    <a href="{{ url('/') }}" class="btn btn-danger mt-4">Try Again / Home</a>
  </div>
</div>
@endsection