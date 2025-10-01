@extends('layouts.home')

@push('css')
<link rel="stylesheet" href="{{ asset('home') }}/css/manualjs.css">
@endpush

@section('content')

<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">Manual JS</h1>
      <div class="hero-description">
        <p>We offer Manual JS Load calculation services with fast turnaround and 24h Delivery Available! Over 20 years
          of experience and ACCA approved software. </p>
        <p>Accurate Manual J calculations are crucial for optimal HVAC system performance. This standard is designed to
          estimate the heating and cooling needs of residential buildings by considering various factors such as square
          footage, insulation levels, window size and types, and local climate conditions which goes in much more detail
          than the outdated sqft formula which a lot of contractors use to size the equipment which leads to oversized
          and inefficient systems with shorter lifespan.</p>

        <p>Manual S offers a crucial framework for determining the sizing of heating and cooling equipment. This manual
          focuses specifically on the selection and sizing of residential HVAC systems, ensuring that they operate
          efficiently and effectively under various conditions.</p>
      </div>
      <a href="#" class="hero-btn">Get Your Manual JS Report</a>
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
      <h2>Room by room Manual J&S</h2>
      <p>
        Room by Room calculations are used when you’re adding mini-splits, as in this case, we need to know the
        individual room load and CFM. They can also be used when you plan to add duct design in the future, but you
        haven’t reached this stage yet. While a Room by Room design can be transitioned to a Manual D (Duct design), a
        Blockload Manual JS can’t, as it’s missing the individual room load.
      </p>
      <br>
      <hr>
      <br><br>
      <h3>Under 2000sqft: $140</h3>
      <h3>Over 2000sqft: $0.07/sqft</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        <h4>Report Includes</h4>
        <ul>
          <li>Manual J (Room by room Load Calculations)</li>
          <li>Manual S (Equipment Selection)</li>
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
          <p>Extra System/ Mini split head: $15<br>
            Express Delivery, Rescheck</p>
        </div>
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img
            src="https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Manual JDS Sample Report">
        </div>
        <a href="#" class="hero-btn">Download (Room by room) Sample Report</a>
      </div>
    </div>
  </div>
</section>

<!--Blockload Manual J&S Report Section -->
<section class="report-section">
  <div class="container">
    <div class="section-title">
      <h2>Blockload Manual J&S</h2>
      <p>
        Block load calculations are perfect for jobs where permits require a Manual J, but you’re only swapping the
        equipment. They make your life simple, and as we don’t have to design the whole house Room by Room, they’re more
        cost-effective.
      </p>
      <br>
      <hr>
      <br><br>
      <h3>Under 2000sqft: $100</h3>
      <h3>Over 2000sqft: $0.05/sqft</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        <h4>Report Includes</h4>
        <ul>
          <li>Manual J (Blockload Load Calculations)</li>
          <li>Manual S (Equipment Selection)</li>
        </ul>

        <p class="note">☆ ACCA Approved Manual JDS<br>
          ☆ ACCA Approved Software "Wrightsoft"<br>
          ☆ Accepted in all 50 US states*</p>

        <p>Please confirm with your Local Municipality what their requirements are.<br>
          A Blockload Manual JS can't be upgraded to Manual D!
          Shorter form available upon request.</p>

        <div class="delivery">
          <h4>Delivery Time</h4>
          <p>3-4 days (depending on the size of the project)<br>
            24h Delivery Available</p>
        </div>

        <div class="extras">
          <h4>Extras</h4>
          <p>Extra System/ Mini split head: $15<br>
            Express Delivery, Rescheck</p>
        </div>
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img
            src="https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Manual JDS Sample Report">
        </div>
        <a href="#" class="hero-btn">Download (Blockload) Sample Report</a>
      </div>
    </div>
  </div>
</section>

<!--Room-by-room design Requirements Section -->
<section class="requirements-section">
  <div class="container">
    <div class="section-title">
      <h2>What's needed?</h2>
      <p>Get familiar with the Requirements.</p>
    </div>

    <div class="requirements-content">
      <div class="requirements-text">
        <h3>What information is needed for Manual JS?</h3>
        <h2>Room-by-room design</h2>
        <h4>Floor plans that include the following information:</h4>
        <ul>
          <li>Measurements (in feet) of all interior walls, including hallways and closets.</li>
          <li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li>
          <li>Room names</li>
          <li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).</li>
          <li>Insulation values of the ceiling, walls, and floors.</li>
          <li>Type of windows and their U value, if known.</li>
          <li>If doing mini splits, please list the areas they would cover and mention if you have a preferred location
            for them.</li>
          <li>Preferred brand of equipment.</li>
        </ul>
      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img
            src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Example Drawing">
        </div>
        <a href="#" class="hero-btn">Download Example Drawing (RBR)</a>
      </div>
    </div>
  </div>
</section>

<!--Blockload design Requirements Section -->
<section class="requirements-section">
  <div class="container">
    <div class="requirements-content">
      <div class="requirements-text">
        <h3>What information is needed for Manual JS?</h3>
        <h2>Blockload design</h2>
        <h4>Floor plans that include the following information:</h4>
        <ul>
          <li>Measurements (in feet) of all interior walls, including hallways and closets.</li>
          <li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li>
          <li>Room names</li>
          <li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).</li>
          <li>Insulation values of the ceiling, walls, and floors.</li>
          <li>Type of windows and their U value, if known.</li>
          <li>If doing mini splits, please list the areas they would cover and mention if you have a preferred location
            for them.</li>
          <li>Preferred brand of equipment.</li>
        </ul>

        <p>If you don’t have official floor plans, you can always create a hand drawing (as shown on this drawing), but
          I urge you to double-check all measurements, as people often miscalculate the measurements. In this case,
          Graph paper will be your best friend.</p>
        <br>
        <p>If you don’t know something or don’t have a preference, I’ll make an educated guess or give you a
          recommendation.</p>
      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img
            src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Example Drawing">
        </div>
        <a href="#" class="hero-btn">Download Example Drawing (Blockload)</a>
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
          <p>A Residential Room by Room Manual J (Load calculations), Manual S (Equipment selection), Manual D (Duct
            design). The manuals are performed using the ACCA-approved software "Wrightsoft" and follow ACCA Manual JDS
            standards.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What's the delivery time?</div>
        <div class="faq-answer">
          <p>The delivery time is most often between 3-4 days, depending on the size of the project. Once I review your
            file, I'll send you a price quote, which will include the delivery time, and it's guaranteed that I'll
            deliver on time or early.</p>
          <p>The delivery time starts once the invoice is paid in full.</p>
          <p>Express delivery is available for an extra charge!</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What software do you use?</div>
        <div class="faq-answer">
          <p>I use the ACCA-certified "Wrightsoft" program, which I find to be the most accurate and detailed on the
            market.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">Are you familiar with the most up-to-date mechanical codes?</div>
        <div class="faq-answer">
          <p>Yes, I am a Master HVAC Contractor License holder for the state of New Jersey and must have code update
            classes to maintain my license. I have completed well over 5000 load calculations for various states.</p>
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
            <li>Radiant design: $0.10/sqft if purchased together with a Manual JDS or Room-by-Room Manual JS.</li>
            <li>Florida R405:
              <ul>
                <li>$50 if ordered with Manual JDS/JS</li>
                <li>If ordered without a Manual JDS/JS it's $140 for a house under 2000sqft and $0.07/sqft for a house
                  over 2000sqft.</li>
              </ul>
            </li>
            <li>Title 24:
              <ul>
                <li>$50 if ordered with Manual JDS/JS</li>
                <li>If ordered without a Manual JDS/JS it's $140 for house under 2000sqft and $0.07/sqft for a house
                  over 2000sqft.</li>
              </ul>
            </li>
            <li>Express delivery: Varies based on the size of the house.</li>
          </ul>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">Can this be used to get a permit?</div>
        <div class="faq-answer">
          <p>Yes, it can. Most jurisdictions require these calculations to obtain a Permit to start construction. The
            Manual JDS is accepted in all 50 states*.</p>
          <p>Some states might require additional forms, such as Florida R405, or California Title 24, which can be
            purchased additionally.</p>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('js')
<script src="{{ asset('home') }}/js/manualjs.js"></script>
@endpush