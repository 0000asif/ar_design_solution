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
    $dynamicPage = \App\Models\Page::findBySlug('terms-of-service');
@endphp

<div class="container">
  <div class="page-wrapper">

    <div class="header-section">
      <h1>{{ $dynamicPage->title ?? 'Terms &amp; Conditions' }}</h1>
      <p>Last Updated: {{ now()->format('F Y') }}</p>
    </div>

    @if ($dynamicPage && $dynamicPage->content)
      <div class="policy-content">
        {!! $dynamicPage->content !!}
      </div>
    @else
      <div class="policy-content">
        <section>
          <h3>1. Acceptance of Terms</h3>
          <p>By using <strong>AR Design Solution</strong> (ardesignsolution.com) and purchasing our engineering design or calculation services, you agree to be bound by these Terms and Conditions. Please read them carefully before initiating an order.</p>
        </section>

        <section>
          <h3>2. Scope of Services</h3>
          <p>We provide technical design reports, HVAC Manual J/D/S calculations, ResCheck, architectural layouts, and material take-offs. Deliverables are generated based on the information, blueprints, and dimensions provided by the client.</p>
        </section>

        <section>
          <h3>3. Client Responsibilities</h3>
          <p>Clients are required to submit accurate plan details and requirements. AR Design Solution is not liable for delayed approvals or revision costs arising from incorrect information provided by the client.</p>
        </section>

        <section>
          <h3>4. Revisions Policy</h3>
          <p>Minor revisions directly linked to the original plan submission are provided free of charge. Structural changes, major floor plan modifications, or scope alterations post-delivery may incur an additional fee.</p>
        </section>

        <section>
          <h3>5. Contact Information</h3>
          <p>If you have any questions regarding our Terms &amp; Conditions, please contact us at <strong>support@ardesignsolution.com</strong>.</p>
        </section>
      </div>
    @endif

  </div>
</div>
@endsection