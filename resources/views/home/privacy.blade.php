@extends('layouts.home')

@push('css')
<style>
  body {
    background-color: #0b0b0b;
    color: #f5f5f5;
    font-family: 'Poppins', sans-serif;
  }

  .page-wrapper {
    max-width: 950px;
    margin: 60px auto;
    background: linear-gradient(145deg, #111111, #1b1b1b);
    border-radius: 18px;
    padding: 45px;
    border: 1px solid #222;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
  }

  .header-section {
    border-bottom: 1px solid #282828;
    padding-bottom: 20px;
    margin-bottom: 30px;
  }

  .header-section h1 {
    color: #0ea5e9;
    font-weight: 700;
    font-size: 2rem;
  }

  .header-section p {
    color: #888;
    font-size: 14px;
    margin: 0;
  }

  .policy-content section {
    margin-bottom: 30px;
  }

  .policy-content h3 {
    color: #00ff99;
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 12px;
  }

  .policy-content p {
    color: #ccc;
    line-height: 1.7;
    font-size: 15px;
  }

  .policy-content ul {
    color: #ccc;
    padding-left: 20px;
  }

  .policy-content li {
    margin-bottom: 8px;
  }

  @media (max-width: 768px) {
    .page-wrapper {
      padding: 25px 18px;
      margin: 30px 10px;
    }
  }
</style>
@endpush

@section('content')
@php
    $dynamicPage = \App\Models\Page::findBySlug('privacy-policy');
@endphp

<div class="container">
  <div class="page-wrapper">

    <div class="header-section">
      <h1>{{ $dynamicPage->title ?? 'Privacy Policy' }}</h1>
      <p>Last Updated: {{ now()->format('F Y') }}</p>
    </div>

    @if ($dynamicPage && $dynamicPage->content)
      <div class="policy-content">
        {!! $dynamicPage->content !!}
      </div>
    @else
      <div class="policy-content">
        <section>
          <h3>1. Information We Collect</h3>
          <p>When you interact with <strong>AR Design Solution</strong> or place an order, we collect information necessary to complete your engineering reports. This includes:</p>
          <ul>
            <li>Contact details (Name, Email Address, Phone Number).</li>
            <li>Project files (Blueprints, Floor Plans, Engineering notes).</li>
            <li>Billing and payment processing details.</li>
          </ul>
        </section>

        <section>
          <h3>2. How We Use Your Information</h3>
          <p>Your information is used strictly to process orders, generate engineering calculations, communicate project status, and improve our services. We do not sell or trade your data to third parties.</p>
        </section>

        <section>
          <h3>3. Data Protection</h3>
          <p>We implement robust security practices to keep your personal information and project blueprints safe from unauthorized access, disclosure, or modification.</p>
        </section>

        <section>
          <h3>4. Contact Us</h3>
          <p>For questions or data access requests regarding this Privacy Policy, please email us at <strong>support@ardesignsolution.com</strong>.</p>
        </section>
      </div>
    @endif

  </div>
</div>
@endsection