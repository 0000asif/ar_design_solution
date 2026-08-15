@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>{{ isset($requirement) ? 'Edit Requirement' : 'Add Requirement' }}</h5>
  </div>

  <div class="card-body">
    <br>
    @include('components/alert')
    <form
      action="{{ isset($requirement) ? route('requirement.update', $requirement->id) : route('requirement.store') }}"
      method="POST" enctype="multipart/form-data">
      @csrf
      @if(isset($requirement))
      @method('PUT')
      @endif

      {{-- Title --}}
      <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $requirement->title ?? '') }}"
          required>
      </div>

      {{-- Title --}}
      <div class="mb-3">
        <label>Sub Title</label>
        <input type="text" name="sub_title" class="form-control" value="{{ old('sub_title', $requirement->sub_title ?? '') }}"
          required>
      </div>

      {{-- Description --}}
      <div class="mb-3">
        <label>Description</label>
        <textarea name="description" rows="6" id="summernote"
          class="form-control">{{ old('description', $requirement->description ?? '') }}</textarea>
      </div>

      {{-- Button Text --}}
      <div class="mb-3">
        <label>Button Text</label>
        <input type="text" name="button_text" class="form-control"
          value="{{ old('button_text', $requirement->button_text ?? '') }}">
      </div>

      {{-- PDF File --}}
      <div class="mb-3">
        <label>PDF File</label>
        <input type="file" name="pdf_file" class="form-control" accept=".pdf">
        @if (!empty($requirement->pdf_file))
        <div class="mt-2">
          <a href="{{ asset('public/' . $requirement->pdf_file) }}" target="_blank">
            View Current PDF
          </a>
        </div>
        @endif
      </div>

      {{-- Image --}}
      <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">
        @if (!empty($requirement->image))
        <div class="mt-2">
          <img src="{{ asset( $requirement->image) }}" width="100" class="rounded">
        </div>
        @endif
      </div>

      <input type="hidden" name="type" value="{{ request('type') }}">

      <button type="submit" class="btn btn-success mt-3">
        {{ isset($requirement) ? 'Update' : 'Save' }}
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