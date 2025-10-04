@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>{{ isset($hero) ? 'Edit Hero Section' : 'Add Hero Section' }}</h5>
  </div>

  <div class="card-body">
    <br>
    @include('components/alert')
    <form action="{{ isset($hero) ? route('hero.update', $hero->id) : route('hero.store') }}" method="POST">
      @csrf
      @if (isset($hero))
      @method('PUT')
      @endif

      {{-- Title --}}
      <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $hero->title ?? '') }}" required>
      </div>
      <input type="hidden" name="type" value="{{ request('type') }}">
      {{-- Description --}}
      <div class="mb-3">
        <label>Description</label>
        <textarea name="description" rows="6" id="summernote"
          class="form-control">{{ old('description', $hero->description ?? '') }}</textarea>
      </div>

      {{-- Button Text --}}
      <div class="mb-3">
        <label>Button Text</label>
        <input type="text" name="button_text" class="form-control"
          value="{{ old('button_text', $hero->button_text ?? '') }}">
      </div>

      {{-- Type --}}
      {{-- <div class="mb-3">
        <label>Type</label>
        <input type="text" name="type" class="form-control" value="{{ old('type', $hero->type ?? '') }}" required>
      </div> --}}

      <button class="btn btn-success mt-3">{{ isset($hero) ? 'Update' : 'Save' }}</button>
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