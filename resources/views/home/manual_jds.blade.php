@extends('layouts.home')

@push('css')
<link rel="stylesheet" href="{{ asset('home') }}/css/manualjds.css">
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">Manual JDS</h1>
      <div class="hero-description">
        <p>We offer Manual JDS Services for Permit with fast turnaround and 24h Delivery Available! Over 20
          years of experience and using ACCA approved software.</p>
        <p>Manual JDS provides essential technical information that HVAC contractors use when choosing HVAC
          equipment for a residential application, ensuring effective system performance and energy
          efficiency.</p>
        <ul>
          <li><strong>Manual J</strong> calculates the heating and cooling loads for the right capacity of
            HVAC equipment.</li>
          <li><strong>Manual D</strong> focuses on duct system design for optimal airflow based on a
            room-by-room need to ensure an evenly heated and cooled home.</li>
          <li><strong>Manual S</strong> specifies equipment selection to match calculated loads and duct
            designs.</li>
        </ul>
        <p>Following these manuals helps avoid issues like system underperformance, temperature imbalances,
          and excess energy use, leading to enhanced indoor comfort, sustainability, and
          cost-effectiveness.</p>
      </div>
      <a href="#" class="hero-btn">Get Your Manual JDS Report</a>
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
      <h2>Manual JDS</h2>
      <h3>Under 2000sqft: $240</h3>
      <h3>Over 2000sqft: $0.12/sqft</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        <h4>Report Includes</h4>
        <ul>
          <li>Manual J (Room by room Load Calculations)</li>
          <li>Manual S (Equipment Selection)</li>
          <li>Manual D (Duct design)
            <ul>
              <li>Duct layout</li>
              <li>Duct sizing</li>
              <li>Grille and Register sizing</li>
              <li>Static pressure report</li>
              <li>Register and Grille CFM</li>
            </ul>
          </li>
        </ul>

        <p class="note">☆ ACCA Approved Manual JDS<br>
          ☆ ACCA Approved Software "Wrightsoft"<br>
          ☆ Accepted in all 50 US states*</p>

        <p>Please confirm with your Local Municipality what their requirements are.<br>
          Shorter form available upon request.</p>

        <div class="delivery">
          <h4>Delivery Time</h4>
          <p>3-4 days (depending on the size of the project)<br>
            24h Delivery Available</p>
        </div>

        <div class="extras">
          <h4>Extras</h4>
          <p>Extra System: $50/each<br>
            Express Delivery, ERV Design, Material Takeoff, Radiant Design, Rescheck, Florida R405,
            Title 24.</p>
        </div>
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img
            src="https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Manual JDS Sample Report">
        </div>
        <a href="#" class="hero-btn">Download Manual JDS Sample Report</a>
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
        <h3>What information is needed for Manual JDS?</h3>
        <h4>Floor plans that include the following information:</h4>
        <ul>
          <li>Measurements (in feet) of all interior walls, including hallways and closets.</li>
          <li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li>
          <li>Room names</li>
          <li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).
          </li>
          <li>Insulation values of the ceiling, walls, and floors.</li>
          <li>Type of windows and their U value, if known.</li>
        </ul>

        <p>If you don't have official floor plans, you can always create a hand drawing (as shown on this
          drawing), but I urge you to double-check all measurements, as people often miscalculate the
          measurements. In this case, Graph paper will be your best friend.</p>

        <p>I'll also need to know what type of system you're installing, its brand, preferred indoor
          temperature, and the type of duct you would like to use.</p>

        <p>If you don't know this information or don't have a preference, I'll make an educated guess or
          give you a recommendation.</p>
      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img
            src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Example Drawing">
        </div>
        <a href="#" class="hero-btn">Download the example drawing</a>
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
        <div class="faq-question">What's included in the Manual JDS package?</div>
        <div class="faq-answer">
          <p>A Residential Room by Room Manual J (Load calculations), Manual S (Equipment selection),
            Manual D (Duct design). The manuals are performed using the ACCA-approved software
            "Wrightsoft" and follow ACCA Manual JDS standards.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What's the delivery time?</div>
        <div class="faq-answer">
          <p>The delivery time is most often between 3-4 days, depending on the size of the project. Once
            I review your file, I'll send you a price quote, which will include the delivery time, and
            it's guaranteed that I'll deliver on time or early.</p>
          <p>The delivery time starts once the invoice is paid in full.</p>
          <p>Express delivery is available for an extra charge!</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What software do you use?</div>
        <div class="faq-answer">
          <p>I use the ACCA-certified "Wrightsoft" program, which I find to be the most accurate and
            detailed on the market.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">Are you familiar with the most up-to-date mechanical codes?</div>
        <div class="faq-answer">
          <p>Yes, I am a Master HVAC Contractor License holder for the state of New Jersey and must have
            code update classes to maintain my license. I have completed well over 5000 load
            calculations for various states.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What's not included in the Manual JDS?</div>
        <div class="faq-answer">
          <p>Anything not covered by Manual JDS.</p>
          <p>Services that can be added to Manual JDS:</p>
          <ul>
            <li>ERV/HRV Design: $50 per ERV/HRV system</li>
            <li>Material takeoff: $150, + $50 per extra system over 3500sqft.</li>
            <li>Rescheck: $75</li>
            <li>Radiant design: $0.10/sqft if purchased together with a Manual JDS or Room-by-Room
              Manual JS.</li>
            <li>Florida R405:
              <ul>
                <li>$50 if ordered with Manual JDS/JS</li>
                <li>If ordered without a Manual JDS/JS it's $140 for a house under 2000sqft and
                  $0.07/sqft for a house over 2000sqft.</li>
              </ul>
            </li>
            <li>Title 24:
              <ul>
                <li>$50 if ordered with Manual JDS/JS</li>
                <li>If ordered without a Manual JDS/JS it's $140 for house under 2000sqft and
                  $0.07/sqft for a house over 2000sqft.</li>
              </ul>
            </li>
            <li>Express delivery: Varies based on the size of the house.</li>
          </ul>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">Can this be used to get a permit?</div>
        <div class="faq-answer">
          <p>Yes, it can. Most jurisdictions require these calculations to obtain a Permit to start
            construction. The Manual JDS is accepted in all 50 states*.</p>
          <p>Some states might require additional forms, such as Florida R405, or California Title 24,
            which can be purchased additionally.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('js')
<script src="{{ asset('home') }}/js/manualjds.js"></script>
@endpush