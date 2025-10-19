@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="box-title mb-0">Edit Blog</h5>
    <a href="{{ route('blogs.index') }}" class="btn btn-secondary btn-sm">Back</a>
  </div>

  @include('components.alert')
  <div class="card-body">

    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
      </div>

      <div class="form-group">
        <label>Sub Title</label>
        <input type="text" name="sub_title" class="form-control" value="{{ $blog->sub_title }}" required>
      </div>

      <div class="form-group">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
        @if($blog->image)
        <img src="{{ asset($blog->image) }}" width="100" class="mt-2 rounded">
        @endif
      </div>

      <div class="form-group">
        <label>Short Description</label>
        <input type="text" name="short_description" class="form-control" value="{{ $blog->short_description }}"
          required>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" id="summernote" class="form-control" rows="6"
          required>{{ $blog->description }}</textarea>
      </div>

      <button type="submit" class="btn btn-primary">Update Blog</button>
    </form>
  </div>
</div>
@endsection

@section('script')
<script>
  $(document).ready(function() {
    $('#summernote').summernote({
      placeholder: 'Write something...',
      tabsize: 2,
      height: 200
    });
    $('.note-toolbar .dropdown-toggle').dropdown();
  });
</script>
@endsection