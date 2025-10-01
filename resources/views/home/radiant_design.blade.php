@extends('layouts.home')

@push('css')
<link rel="stylesheet" href="{{ asset('home') }}/css/radiant_design.css">
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-text">
      <h1 class="hero-title">Radiant design</h1>
      <div class="hero-description">
        <p>We offer Manual JDS Services for Permit with fast turnaround and 24h Delivery Available! Over 20
          years of experience and using ACCA approved software.</p>
        <p> <b>Radiant underfloor heating</b> operates by distributing heat evenly across the floor surface,
          creating a consistent warmth that rises gradually throughout the space. This eliminates cold
          spots and drafts commonly associated with traditional heating methods. Moreover, its remarkable
          design flexibility allows it to be integrated into various flooring materials, from tile to
          hardwood, making it an attractive option for renovations and new constructions alike.</p>
        <p>Ultimately, as energy efficiency becomes increasingly crucial in our fight against climate
          change, the demand and relevance of radiant underfloor heating designs are likely to grow,
          shaping the future of comfortable living spaces.</p>
      </div>
      <a href="#" class="hero-btn">Get Your Radiant design</a>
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
      <h2>Radiant design</h2>
      <h3>Under 2000sqft: $240</h3>
      <h3>Over 2000sqft: $0.12/sqft</h3>
    </div>

    <div class="report-content">
      <div class="report-details">
        <h4>Report Includes</h4>
        <ul>
          <li>Radiant Heating Design</li>
          <li>Room by room Load Calculations</li>
          <li>Piping layout for radiant tubing</li>
          <li>List of tubbing and manifolds</li>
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
            Express Delivery, Material Takeoff & Near boiler piping diagram, Manual JDS, Rescheck</p>
        </div>
      </div>

      <div class="report-sample">
        <div class="report-sample-img">
          <img
            src="https://images.unsplash.com/photo-1581094794329-c8112a89af24?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Manual JDS Sample Report">
        </div>
        <a href="#" class="hero-btn">Download Radint Design Sample Report</a>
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
        <h3>What information is needed for Radiant Design</h3>
        <h4>Floor plans that include the following information:</h4>
        <ul>
          <li>Measurements (in feet) of all interior walls, including hallways and closets.</li>
          <li>Windows, skylights, and exterior doors marked on the drawing and their size (WxH).</li>
          <li>Marked bathtubs and stairs.</li>
          <li>Room names</li>
          <li>Ceiling height and marked vaulted areas (height of their low and high point or roof pitch).
          </li>
          <li>Insulation values of the ceiling, walls, and floors.</li>
          <li>Type of windows and their U value, if known.</li>
          <li>Preferred brand of equipment.</li>
        </ul>

        <p>If you don't have official floor plans, you can always create a hand drawing (as shown on this
          drawing), but I urge you to double-check all measurements, as people often miscalculate the
          measurements. In this case, Graph paper will be your best friend.</p>
        <br>
        <p>I’ll also need to know the Insulation values of the ceiling, walls, and floors, ceiling height,
          what type of system you’re installing, and the type of tubbing.</p>
        <br>
        <p>If you don’t know this information or don’t have a preference, I’ll make an educated guess or
          give you a recommendation.</p>
      </div>

      <div class="requirements-sample">
        <div class="requirements-sample-img">
          <img
            src="https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
            alt="Example Drawing">
        </div>
        <a href="#" class="hero-btn">Download Example Radiant Drawing</a>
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
        <div class="faq-question">What’s included in the Radiant Design package?</div>
        <div class="faq-answer">
          <p>A Radiant design with a Room-by-room load calculation and a list of tubbing and manifolds
            required for the loop installation.*If you’re purchasing a Material Takeoff, it will include
            a near-boiler piping diagram with the takeoff and material list required to go from the
            boiler to the loop manifolds.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What information is needed to start?</div>
        <div class="faq-answer">
          <p>A drawing of the house with the size of ALL walls and dimensions (WxH) of all windows and
            exterior doors, as well as a filled Price Quote form. The form will contain questions such
            as equipment preference, construction details, and so on.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">What's the delivery time?</div>
        <div class="faq-answer">
          <p>The delivery time is most often between 3-4 days, depending on the size of the project. Once
            I review your file, I'll send you a price quote, which will include the delivery time, and
            it's guaranteed that I'll deliver on time or early. <br>*The delivery time starts from the
            time the invoice is paid.</p>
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
        <div class="faq-question">Can this be used to get a permit?</div>
        <div class="faq-answer">
          <p>Yes, it can. Most jurisdictions require these calculations to obtain a Permit to start
            construction.</p>
        </div>
      </div>

      <div class="faq-item">
        <div class="faq-question">Can a Blockload be upgraded to Radiant Design?</div>
        <div class="faq-answer">
          <p>No, a Blockload can’t be upgraded to a Radiant Design, as Radiant needs the individual room
            load requirements. If you plan to add a Radiant design in the near future, please place an
            order for a Room-by-Room <b>Manual JS.</b>
          </p>

        </div>
      </div>
    </div>
  </div>
</section>
@endsection

@push('js')
<script src="{{ asset('home') }}/js/radiant_design.js"></script>
@endpush