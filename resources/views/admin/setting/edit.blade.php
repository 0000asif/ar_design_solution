@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header">
    <h5 class="box-title">Site Settings</h5>
  </div>
  <div class="card-body">
    @include('components.alert')

    <form action="{{ route('settings.update', $setting->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      {{-- Site Title --}}
      <div class="form-group">
        <label>Site Title</label>
        <input type="text" name="site_title" class="form-control" value="{{ $setting->site_title }}">
      </div>

      {{-- Short Description --}}
      <div class="form-group">
        <label>Short Description</label>
        <textarea name="short_description" class="form-control" rows="3">{{ $setting->short_description }}</textarea>
      </div>

      {{-- Copyright --}}
      <div class="form-group">
        <label>Copyright Text</label>
        <textarea name="copyright_text" class="form-control" rows="2">{{ $setting->copyright_text }}</textarea>
      </div>

      {{-- Address --}}
      <div class="form-group">
        <label>Address</label>
        <textarea name="address" class="form-control" rows="2">{{ $setting->address }}</textarea>
      </div>

      {{-- Abour Site --}}
      <div class="form-group">
        <label>About Site</label>
        <textarea name="about_site" rows="6" id="summernote"
          class="form-control">{{ old('about_site', $setting->about_site ?? '') }}</textarea>
      </div>

      {{-- Video link --}}
      <div class="form-group">
        <label>Video Link</label>
        <input type="url" name="video_link" class="form-control" value="{{ $setting->video_link }}">
      </div>


      {{-- Contact Info --}}
      <div class="form-row">
        <div class="form-group col-md-4">
          <label>Phone</label>
          <input type="text" name="phone" class="form-control" value="{{ $setting->phone }}">
        </div>
        <div class="form-group col-md-4">
          <label>WhatsApp(with country code)</label>
          <input type="text" name="whatsapp" class="form-control" value="{{ $setting->whatsapp }}">
        </div>
        <div class="form-group col-md-4">
          <label>Email</label>
          <input type="email" name="email" class="form-control" value="{{ $setting->email }}">
        </div>
      </div>

      {{-- Social Media --}}
      <div class="form-row">
        <div class="form-group col-md-6">
          <label>Facebook</label>
          <input type="url" name="facebook" class="form-control" value="{{ $setting->facebook }}">
        </div>
        <div class="form-group col-md-6">
          <label>Twitter</label>
          <input type="url" name="twitter" class="form-control" value="{{ $setting->twitter }}">
        </div>
        <div class="form-group col-md-6">
          <label>LinkedIn</label>
          <input type="url" name="linkedin" class="form-control" value="{{ $setting->linkedin }}">
        </div>
        <div class="form-group col-md-6">
          <label>YouTube</label>
          <input type="url" name="youtube" class="form-control" value="{{ $setting->youtube }}">
        </div>
      </div>

      {{-- SEO Settings --}}
      <div class="form-group">
        <label>Meta Title</label>
        <input type="text" name="meta_title" class="form-control" value="{{ $setting->meta_title }}">
      </div>
      <div class="form-group">
        <label>Meta Description</label>
        <textarea name="meta_description" class="form-control" rows="3">{{ $setting->meta_description }}</textarea>
      </div>
      <div class="form-group">
        <label>Meta Keywords</label>
        <input type="text" name="meta_keywords" class="form-control" value="{{ $setting->meta_keywords }}">
      </div>
      <div class="form-group">
        <label>Meta Image</label>
        @if ($setting->meta_image)
        <div><img src="{{ asset('public/'.$setting->meta_image) }}" height="60"></div>
        @endif
        <input type="file" name="meta_image" class="form-control mt-2">
      </div>

      {{-- Logo --}}
      <div class="form-group">
        <label>Logo</label><br>
        @if ($setting->logo)
        <img src="{{ asset('public/'.$setting->logo) }}" height="60">
        @endif
        <input type="file" name="logo" class="form-control mt-2">
      </div>

      {{-- Favicon --}}
      <div class="form-group">
        <label>Favicon</label><br>
        @if ($setting->favicon)
        <img src="{{ asset('public/'.$setting->favicon) }}" height="60">
        @endif
        <input type="file" name="favicon" class="form-control mt-2">
      </div>

      <button type="submit" class="btn btn-primary">Update Settings</button>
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