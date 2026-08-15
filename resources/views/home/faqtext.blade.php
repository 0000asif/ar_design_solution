@php
$homepage = App\Models\Homepage::first();
@endphp
  <div class="section-title">
      <h2>{{ $homepage->faq_title }}</h2>
      <p>{{ $homepage->faq_subtitle }}</p>
    </div>