@extends('layouts.home')

@push('css')
<link rel="stylesheet" href="{{ asset('home') }}/css/plumbing_design.css">
@endpush


@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">Plumbing</h1>
      <div class="hero-description">
        <p>Get a Plumbing Compliance Certificate for $75 with 2-day guaranteed delivery. Plumbing determines
          whether your home or addition meets the IECC energy codes.</p>
        <p><b>Plumbing energy efficiency calculations</b> have emerged as a crucial tool for assessing and
          ensuring compliance with established energy codes. These calculations systematically determine a
          building’s thermal performance by evaluating insulation values, window efficiencies, and overall
          energy consumption. By effectively balancing energy expenditure with sustainability, Rescheck
          calculations facilitate architects and builders in making informed decisions that enhance energy
          conservation practices. Understanding the significance and application of these calculations is
          vital, as they play a crucial role in guiding construction practices toward more
          energy-efficient outcomes.</p>
      </div>
      <a href="#" class="hero-btn">Get Your Plumbing design</a>
    </div>
  </div>
</section>

<!-- Pricing Reminder Section -->
<section class="pricing-reminder">
  <div class="container">
    <h2>Pricing</h2>
    <p>Our transparent pricing structure caters to homeowners and businesses of all sizes.</p>
  </div>
</section>

<!-- Report Section -->
<section class="report-section">
  <div class="container">
    <div class="section-title">
      <h2>Plumbing</h2>
      <h3>$75 with 2 day delivery</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        <h4>Report Includes</h4>
        <ul>
          <li><b>Plumbing</b></li>
          <li>Residential Energy Compliance Certificate</li>
          <li>Energy efficiency calculations</li>
        </ul>

        <p class="note">☆ Using Plumbing<br>
          ☆List of states that accept Plumbing <a href="">link</a><br>
          ☆ Accepted in all 50 US states*</p>

        <p>*The majority of the United States uses Plumbing to show compliance. However, some states allow
          Plumbing use by county or jurisdiction rather than statewide, so please confirm with your Local
          Municipality what their requirements are. <br><br>
          *As the only way to create a Plumbing is to use the Governmentwebsite, the delivery time may be
          extended in case their website isdown and they haven’t issued a warning, which is out of my
          control.

        </p>

        <div class="delivery">
          <h4>Delivery Time</h4>
          <p>2 business days<br>
            24h Delivery Available</p>
        </div>

        <!-- <div class="extras">
                        <h4>Extras</h4>
                        <p>Extra System: $50/each<br>
                        Express Delivery, Material Takeoff & Near boiler piping diagram, Manual JDS, Rescheck</p>
                    </div> -->
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img
            src="https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Rescheck Sample Report">
        </div>
        <a href="#" class="hero-btn">Download Plumbing Sample Report</a>
      </div>
    </div>
  </div>
</section>

<!-- Requirements Section -->
<section class="requirements-section">
  <div class="container">
    <div class="section-title">
      <h2>What's needed?</h2>
      <p>Get familiar with the Requirements.</p>
    </div>

    <div class="requirements-content">
      <div class="requirements-text">
        <h3>What information is needed for Plumbing?</h3>
        <h4>Floor plans that include the following information:</h4>
        <ul>
          <li>Measurements (in feet) of all interior walls, including hallways and closets.</li>
          <li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li>
          <li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).
          </li>
          <li>Insulation values of the ceiling, walls, and floors.</li>
          <li>Type of windows and their U value, if known.</li>
          <li>IECC year.</li>
        </ul>

        <p>If you don’t have official floor plans, you can always create a hand drawing (as shown on this
          drawing), but I urge you to double-check all measurements, as people often miscalculate the
          measurements. In this case, Graph paper will be your best friend.</p>

      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img
            src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Example Drawing">
        </div>
        <a href="#" class="hero-btn">Download Example Plumbing Drawing </a>
      </div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
  <div class="container">
    <div class="section-title">
      <h2>Questions & Answers</h2>
      <p>Be informed what's included in the package and the project's requirements</p>
    </div>

    <div class="faq-container">
      <div class="faq-item">
        <div class="faq-question">What’s included in the Plumbing package?</div>
        <div class="faq-answer">
          <p>Energy efficiency code compliance certificate. This certificate determines whether newly
            built homes, additions, and alterations meet the requirements of the International Energy
            Conservation Code (IECC) or the National Energy Code.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What information is needed to start?</div>
        <div class="faq-answer">
          <p>A drawing of the house with the size of all exterior walls, dimensions (WxH) of all windows
            and exterior doors, insulation values, address, and a filled price quote form.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What's the delivery time?</div>
        <div class="faq-answer">
          <p>The delivery time is most often 2 days, with the exception of very big projects. Once I
            review your file, I'll send you a price quote, which will include the delivery time, and
            it's guaranteed that I'll deliver on time or early.<br>
            *The delivery time starts from the time the invoice is paid.</p>
        </div>
      </div>
      <div class="faq-item">
        <div class="faq-question">What software do you use?</div>
        <div class="faq-answer">
          <p>I use the ACCA-certified “Wrightsoft” program with the Right-Radiant module. I find it to be
            the most accurate and detailed program on the market.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What’s the difference between Plumbing, Rescheck and Manual J?</div>
        <div class="faq-answer">
          <p>Plumbing measures the suitability of your building’s insulation envelope against your local
            climate zone and gives you a pass or fail score. Manual J measures the building envelope
            versus the climate zone and gives you sensible heat gain, latent heat gain, and total heat
            loss.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">Will my building department accept the Plumbing forms you send?</div>
        <div class="faq-answer">
          <p>The majority of the United States uses Plumbing to show compliance. However, some states
            allow REScheck use by county or jurisdiction rather than statewide, so please confirm with
            your Local Municipality what their requirements are. For a list of states that accept
            Plumbing, click <a href="">Here</a>.</b>
          </p>

        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('js')
<script src="{{ asset('home') }}/js/plumbing_design.js"></script>
@endpush