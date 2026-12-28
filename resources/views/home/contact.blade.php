@extends('layouts.home')

@push('css')
  <style>
    body {
      background-color: #0b0b0b;
      color: #f5f5f5;
      font-family: 'Poppins', sans-serif;
    }

    .page-wrapper {
      max-width: 1000px;
      margin: 60px auto;
      background: linear-gradient(145deg, #111111, #1b1b1b);
      border-radius: 18px;
      padding: 40px;
      border: 1px solid #222;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .header-section {
      text-align: center;
      margin-bottom: 35px;
    }

    .header-section h1 {
      color: #0ea5e9;
      font-weight: 700;
      font-size: 2rem;
    }

    .header-section p {
      color: #aaa;
      font-size: 15px;
    }

    .contact-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 30px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      margin-bottom: 15px;
    }

    .form-group label {
      font-size: 14px;
      color: #d1d5db;
      margin-bottom: 8px;
    }

    .required {
      color: #ef4444;
    }

    .form-input,
    .form-textarea {
      padding: 12px 16px;
      border: 1px solid #374151;
      border-radius: 8px;
      font-size: 15px;
      transition: all 0.3s ease;
      background: #1f2937;
      color: #ffffff;
    }

    .form-input:focus,
    .form-textarea:focus {
      border-color: #0ea5e9;
      box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.25);
      outline: none;
    }

    .btn-submit {
      background: linear-gradient(90deg, #00ff99, #00cc7a);
      color: #000;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 14px 35px;
      border-radius: 8px;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      width: 100%;
    }

    .btn-submit:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 20px rgba(0, 255, 153, 0.3);
      background: linear-gradient(90deg, #00cc7a, #00ff99);
    }

    .contact-info-card {
      background: #151515;
      padding: 25px;
      border-radius: 12px;
      border: 1px solid #282828;
      margin-bottom: 20px;
    }

    .contact-info-card h4 {
      color: #00ff99;
      font-size: 1.1rem;
      margin-bottom: 12px;
    }

    .contact-info-card p {
      color: #ccc;
      font-size: 14px;
      margin-bottom: 8px;
    }

    @media (max-width: 768px) {
      .page-wrapper {
        padding: 25px 18px;
        margin: 30px 10px;
      }

      .contact-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
@endpush

@section('content')
@php
    $dynamicPage = \App\Models\Page::findBySlug('contact');
@endphp

  <div class="container">
    <div class="page-wrapper">

      <div class="header-section">
        <h1>{{ $dynamicPage->title ?? 'Contact Us' }}</h1>
        <p>Have questions about a project or need assistance? Reach out to our engineering team.</p>
      </div>

      @if(session('success'))
        <div class="alert alert-success mb-4"
          style="background: #064e3b; border: 1px solid #047857; color: #a7f3d0; border-radius: 8px; padding: 12px 20px;">
          {{ session('success') }}
        </div>
      @endif

      <div class="contact-grid">
        <!-- Contact Form -->
        <form action="{{ route('contact.send') }}" method="POST">
          @csrf
          <div class="form-group">
            <label for="name">Your Name <span class="required">*</span></label>
            <input type="text" id="name" name="name" class="form-input" required placeholder="John Doe">
          </div>

          <div class="form-group">
            <label for="email">Email Address <span class="required">*</span></label>
            <input type="email" id="email" name="email" class="form-input" required placeholder="example@mail.com">
          </div>

          <div class="form-group">
            <label for="subject">Subject <span class="required">*</span></label>
            <input type="text" id="subject" name="subject" class="form-input" required
              placeholder="Inquiry regarding Manual J Calculation">
          </div>

          <div class="form-group">
            <label for="message">Message <span class="required">*</span></label>
            <textarea id="message" name="message" rows="4" class="form-textarea" required
              placeholder="Tell us about your project..."></textarea>
          </div>

          <button type="submit" class="btn-submit">Send Message</button>
        </form>

        <!-- Contact Info -->
        <div>
          @if ($dynamicPage && $dynamicPage->content)
            <div class="contact-dynamic-content contact-info-card">
              {!! $dynamicPage->content !!}
            </div>
          @endif

          <div class="contact-info-card">
            <h4>📍 Direct Communication</h4>
            <p><strong>Email:</strong> {{ \App\Models\Setting::first()->email ?? 'support@ardesignsolution.com' }}</p>
            <p><strong>Website:</strong> www.ardesignsolution.com</p>
            <p><strong>Support Hours:</strong> 24/7 Hours</p>
          </div>

          <div class="contact-info-card" style="border-color: #0ea5e9;">
            <h4 style="color: #0ea5e9;">💡 Ready to start your project?</h4>
            <p>Skip the wait! Request an instant estimate directly on our price quote page.</p>
            <a href="{{ url('/price-quote') }}" class="btn-submit"
              style="display: block; text-align: center; text-decoration: none; margin-top: 15px; background: linear-gradient(90deg, #0ea5e9, #0284c7); color: #fff;">Get
              Price Quote</a>
          </div>
        </div>
      </div>

    </div>
  </div>
@endsection
{{-- ============================================================ --}}
{{-- dataLayer Push - Contact Form Submit (generate_lead) --}}
{{-- ============================================================ --}}
@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('contactForm');
      const submitBtn = document.getElementById('submitBtn');

      if (form) {
        form.addEventListener('submit', function (e) {
          // ===== GA4 dataLayer Push =====
          window.dataLayer = window.dataLayer || [];
          window.dataLayer.push({
            'event': 'generate_lead',
            'lead_source': 'contact_form',
            'form_data': {
              'name': document.getElementById('name').value,
              'email': document.getElementById('email').value,
              'subject': document.getElementById('subject').value,
              'message_length': document.getElementById('message').value.length
            }
          });

          // ===== Meta Pixel Lead Event (ঐচ্ছিক) =====
          // যদি Meta Pixel চালু থাকে, তাহলে:
          if (typeof fbq !== 'undefined') {
            fbq('track', 'Lead', {
              content_name: 'Contact Form',
              content_category: 'Lead Generation'
            });
          }

          // ফর্ম সাবমিট হতে দিন (ডিফল্ট behaviour)
          // যদি AJAX-এ সাবমিট করতে চান, তাহলে এখানে e.preventDefault() দিয়ে fetch করুন
        });
      }
    });
  </script>
@endpush