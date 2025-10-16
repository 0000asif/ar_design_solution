@extends('admin.masterAdmin')

@section('content')
<div class="row">
  <div class="col-lg-12">
    <div class="card card-fullheight">
      <div class="card-header">
        <h5 class="box-title">{{ isset($design) ? 'Edit Design' : 'Add Design' }}</h5>
      </div>

      <div class="card-body">
        @include('components.alert')

        {!! Form::open([
        'url' => isset($design) ? route('designs.update', $design->id) : route('designs.store'),
        'method' => isset($design) ? 'PUT' : 'POST',
        'files' => true,
        ]) !!}

        <div class="row">
          {{-- Category --}}
          <div class="col-12 col-md-6">
            <div class="form-group mb-4">
              <label>Category <span style="color: red;">*</span></label>
              <select name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $design->category_id ?? '') == $category->id ?
                  'selected' : '' }}>
                  {{ $category->name }}
                </option>
                @endforeach
              </select>
            </div>
          </div>

          {{-- Title --}}
          <div class="col-12 col-md-6">
            <div class="form-group mb-4">
              <label>Title <span style="color: red;">*</span></label>
              <input type="text" name="title" class="form-control" value="{{ old('title', $design->title ?? '') }}"
                required>
            </div>
          </div>


          {{-- Image --}}
          <div class="col-12 col-md-6">
            <div class="form-group mb-4">
              <label>Image <span style="color: red;">*</span></label>
              <input type="file" name="image" class="form-control" {{ isset($design) ? '' : 'required' }}>
              @if (isset($design) && $design->image)
              <div class="mt-2">
                <img src="{{ asset($design->image) }}" width="100" alt="Current Image">
              </div>
              @endif
            </div>
          </div>

          {{-- Tag --}}
          <div class="col-12 col-md-6">
            <div class="form-group mb-4">
              <label>Tag</label>
              <input type="text" name="tag" class="form-control" value="{{ old('tag', $design->tag ?? '') }}" required>
            </div>
          </div>

          {{-- Short Description --}}
          <div class="col-12">
            <div class="form-group mb-4">
              <label>Short Description <span style="color: red;">*</span></label>
              <textarea name="short_description" class="form-control" rows="2"
                required>{{ old('short_description', $design->short_description ?? '') }}</textarea>
            </div>
          </div>

          {{-- Description --}}
          <div class="col-12">
            <div class="form-group mb-4">
              <label>Description <span style="color: red;">*</span></label>
              <textarea name="description" class="form-control" rows="4"
                required>{{ old('description', $design->description ?? '') }}</textarea>
            </div>
          </div>

          {{-- Price & Discount Price --}}
          <div class="col-12 col-md-6">
            <div class="form-group mb-4">
              <label>Price <span style="color: red;">*</span></label>
              <input type="number" step="0.01" name="price" class="form-control"
                value="{{ old('price', $design->price ?? '') }}" required>
            </div>
          </div>

          <div class="col-12 col-md-6">
            <div class="form-group mb-4">
              <label>Discount Price </label>
              <input type="number" step="0.01" name="dis_price" class="form-control"
                value="{{ old('dis_price', $design->dis_price ?? '') }}">
            </div>
          </div>

          {{-- Features (JSON) --}}
          <div class="col-12">
            <div class="form-group mb-4">
              <label for="features" class="form-label">
                Features <span class="text-danger">*</span>
              </label>

              <input type="text" class="form-control @error('features') is-invalid @enderror" name="features"
                id="features" placeholder="e.g. Responsibility1, Responsibility2"
                value="{{ old('features', isset($design) && $design->features ? implode(', ', $design->features) : '') }}">

              <small class="form-text text-muted">
                Enter multiple features separated by commas. Example: <strong>Responsibility1, Responsibility2</strong>
              </small>

              @error('features')
              <div class="invalid-feedback">
                {{ $message }}
              </div>
              @enderror
            </div>
          </div>

        </div>

        <div class="form-group">
          <button type="submit" class="btn btn-primary mr-2">
            {{ isset($design) ? 'Update' : 'Submit' }}
          </button>
        </div>

        {!! Form::close() !!}
      </div>
    </div>
  </div>
</div>
@endsection