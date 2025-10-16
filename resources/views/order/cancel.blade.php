@extends('layouts.home')

@section('content')
<style>
  .cancel-wrapper {
    padding: 60px 20px;
    background: #fffaf0;
    border-radius: 10px;
    max-width: 600px;
    margin: 50px auto;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  .cancel-icon {
    font-size: 70px;
    color: #ffc107;
    margin-bottom: 20px;
  }

  .cancel-heading {
    font-size: 30px;
    color: #333;
    margin-bottom: 10px;
  }

  .cancel-subtext {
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

<div class="cancel-wrapper text-center">
  <div class="cancel-icon">
    ⚠️
  </div>
  <h2 class="cancel-heading">Payment Cancelled</h2>
  <p class="cancel-subtext">You cancelled the transaction.</p>

  <div class="back-home">
    <a href="{{ url('/') }}" class="btn btn-warning mt-4">Back to Home</a>
  </div>
</div>
@endsection