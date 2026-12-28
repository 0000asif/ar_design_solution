@extends('admin.masterAdmin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="box-title">{{ isset($page) && $page->exists ? 'Edit Page' : 'Create New Page' }}</h5>
    </div>

    <div class="card-body">
        @include('components.alert')

        <form action="{{ isset($page) && $page->exists ? route('pages.update', $page->id) : route('pages.store') }}"
              method="POST">
            @csrf
            @if (isset($page) && $page->exists)
                @method('PUT')
            @endif

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Page Title</label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $page->title ?? '') }}" required>
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group col-md-6">
                    <label>URL Slug (auto-generated if left blank)</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror"
                           value="{{ old('slug', $page->slug ?? '') }}"
                           placeholder="e.g. about, privacy-policy">
                    @error('slug')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label>Page Content</label>
                <textarea name="content" id="summernote" rows="14" class="form-control" required>{{ old('content', $page->content ?? '') }}</textarea>
                @error('content')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Meta Title (SEO)</label>
                    <input type="text" name="meta_title" class="form-control"
                           value="{{ old('meta_title', $page->meta_title ?? '') }}">
                </div>

                <div class="form-group col-md-6">
                    <label>Meta Description (SEO)</label>
                    <textarea name="meta_description" class="form-control" rows="2"
                              style="resize: vertical;">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
                </div>
            </div>

            <div class="form-group mb-3">
                <div class="custom-checkbox">
                    <label>
                        <input type="checkbox" name="is_active" value="1"
                               {{ old('is_active', $page->is_active ?? true) ? 'checked' : '' }}>
                        Page is active (visible on the website)
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-success">
                {{ isset($page) && $page->exists ? 'Update Page' : 'Create Page' }}
            </button>
            <a href="{{ route('pages.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
    $(function () {
        $('#summernote').summernote({
            placeholder: 'Write page content...',
            tabsize: 2,
            height: 400
        });
    });
</script>
@endsection