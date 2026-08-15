@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>{{ isset($pricing) ? 'Edit Pricing Plan' : 'Add Pricing Plan' }}</h5>
  </div>

  <div class="card-body">
    <br>
    @include('components/alert')
    <form action="{{ isset($pricing) ? route('pricing.update', $pricing->id) : route('pricing.store') }}" method="POST"
      enctype="multipart/form-data">
      @csrf
      @if (isset($pricing))
      @method('PUT')
      @endif

      <input type="hidden" name="type" value="{{ request('type') }}">

      
      @php
          $routename =  request()->route()->getName() ;
      @endphp
      @if ($routename != 'blockload')
        {{-- Title --}}
        <div class="mb-3">
          <label>Pricing Title</label>
          <input type="text" name="main_price_text" class="form-control" value="{{ old('main_price_text', $pricing->main_price_text ?? '') }}" required>
        </div>

        {{-- Title --}}
        <div class="mb-3">
          <label>Pricing Description</label>
          <input type="text" name="main_price_desc" class="form-control" value="{{ old('main_price_desc', $pricing->main_price_desc ?? '') }}" required>
        </div>
      @endif
      {{-- Title --}}
      <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $pricing->title ?? '') }}" required>
      </div>

      {{-- Description --}}
      <div class="mb-3">
        <label>Description</label>
        <textarea name="description" rows="6" id="summernote"
          class="form-control">{{ old('description', $pricing->description ?? '') }}</textarea>
      </div>

      {{-- Price --}}
      <div class="mb-3">
        <label>Price ($)</label>
        <input type="number" step="0.01" name="price" class="form-control"
          value="{{ old('price', $pricing->price ?? '') }}" required>
      </div>

      @if (request('type') === 'js' || request('type') === 'jds' || request('type') === 'radiant')

      {{-- Under Price --}}
      <div class="mb-3">
        <label>Under Price ($)</label>
        <input type="number" step="0.01" name="under_price" class="form-control"
          value="{{ old('under_price', $pricing->under_price ?? '') }}" required>
      </div>

      {{-- Over Price --}}
      <div class="mb-3">
        <label>Over Price ($)[Per sqft]</label>
        <input type="number" step="0.01" name="over_price" class="form-control"
          value="{{ old('over_price', $pricing->over_price ?? '') }}" required>
      </div>

      {{-- Over Price --}}
      <div class="mb-3">
        <label>Square Fit</label>
        <input type="number" step="0.01" name="sqft_number" class="form-control"
          value="{{ old('sqft_number', $pricing->sqft_number ?? '0.00') }}" required>
      </div>

      @endif


      @if (request('type') === 'electrical' || request('type') === 'rescheck')

      {{-- Over Price --}}
      <div class="mb-3">
        <label>Days</label>
        <input type="number" step="1" name="days" class="form-control"
          value="{{ old('days', $pricing->days ?? '0') }}" required>
      </div>

      @endif

      {{-- Features --}}
      {{-- <div class="mb-3">
        <label>Features <small class="text-muted">(comma separated)</small></label>
        <input type="text" name="features" class="form-control" value="{{ old('features', $pricing->features ?? '') }}">
      </div> --}}

      {{-- Button Text --}}
      <div class="mb-3">
        <label>Button Text</label>
        <input type="text" name="button_text" class="form-control"
          value="{{ old('button_text', $pricing->button_text ?? '') }}">
      </div>

      {{-- PDF File --}}
      <div class="mb-3">
        <label>PDF File</label>
        <input type="file" name="pdf_file" class="form-control">
        @if (!empty($pricing->pdf_file))
        <a href="{{ asset('public/' . $pricing->pdf_file) }}" target="_blank" class="d-block mt-2">
          View Current File
        </a>
        @endif
      </div>

      {{-- Image --}}
      <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" accept="image/*" class=" form-control">
        @if (!empty($pricing->image))
        <img src="{{ asset($pricing->image) }}" alt="Image" width="100" class="mt-2 rounded">
        @endif
      </div>

      <button type="submit" class="btn btn-success mt-3">
        {{ isset($pricing) ? 'Update' : 'Save' }}
      </button>
    </form>
  </div>
</div>

<script>
  $('#summernote').summernote({
                placeholder: 'Write something...',
                tabsize: 2,
                height: 100
            });
            $('.dropdown-toggle').dropdown()
</script>

@endsection