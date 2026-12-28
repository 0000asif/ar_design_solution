@extends('layouts.home')

@push('css')
<style>
  body {
    background-color: #0b0b0b;
    color: #f5f5f5;
    font-family: 'Poppins', sans-serif;
  }

  .page-wrapper {
    max-width: 1100px;
    margin: 60px auto;
    background: linear-gradient(145deg, #111111, #1b1b1b);
    border-radius: 18px;
    padding: 50px;
    border: 1px solid #222;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
  }

  .header-section {
    text-align: center;
    margin-bottom: 45px;
  }

  .header-section h1 {
    color: #0ea5e9;
    font-weight: 700;
    font-size: 2.2rem;
    margin-bottom: 10px;
  }

  .header-section p {
    color: #aaa;
    font-size: 16px;
    max-width: 650px;
    margin: 0 auto;
  }

  .info-card {
    background: #151515;
    padding: 30px;
    border-radius: 14px;
    border: 1px solid #282828;
    margin-bottom: 30px;
  }

  .info-card h3 {
    color: #00ff99;
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 15px;
  }

  .info-card p {
    color: #ccc;
    line-height: 1.8;
    font-size: 15px;
  }

  .features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 30px;
  }

  .feature-box {
    background: #1f2937;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #374151;
    transition: all 0.3s ease;
  }

  .feature-box:hover {
    border-color: #00ff99;
    transform: translateY(-3px);
  }

  .feature-box h4 {
    color: #0ea5e9;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 10px;
  }

  .feature-box p {
    color: #bbb;
    font-size: 14px;
    margin: 0;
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
    $dynamicPage = \App\Models\Page::findBySlug('about');
@endphp

<div class="container">
  <div class="page-wrapper">
    
    <div class="header-section">
      <h1>{{ $dynamicPage->title ?? 'About AR Design Solution' }}</h1>
      @if ($dynamicPage)
        <p>Delivering high-precision engineering calculations, MEP design, architectural plans, and structural estimation tailored to your building requirements.</p>
      @endif
    </div>

    @if ($dynamicPage && $dynamicPage->content)
      <div class="policy-content about-dynamic-content">
        {!! $dynamicPage->content !!}
      </div>
    @else
      <div class="info-card">
        <h3>Who We Are</h3>
        <p>
          At <strong>AR Design Solution</strong>, we specialize in providing code-compliant engineering calculations and design services for residential and commercial projects across North America. From precise HVAC Manual J/D/S calculations to structural architecture and material take-offs, we bridge the gap between architectural vision and engineering reality.
        </p>
        <p class="mb-0 mt-3">
          Our dedicated team of professionals ensures fast turnaround times, precise standards, and smooth permit approval processes for contractors, builders, and homeowners.
        </p>
      </div>

      <div class="features-grid">
        <div class="feature-box">
          <h4>⚡ Fast Turnaround</h4>
          <p>Rapid delivery on HVAC calculations and design reports to keep your projects on schedule.</p>
        </div>

        <div class="feature-box">
          <h4>✅ Code Compliant</h4>
          <p>Fully compliant with ACCA Manual J/D/S standards, ResCheck, and local building codes.</p>
        </div>

        <div class="feature-box">
          <h4>🛠️ Comprehensive Services</h4>
          <p>End-to-end design solutions including Electrical, Plumbing, Radiant, and Architectural designs.</p>
        </div>
      </div>
    @endif

  </div>
</div>
@endsection