@extends('admin.masterAdmin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>{{ isset($homepage) ? 'Edit Homepage Content' : 'Add Homepage Content' }}</h5>
    </div>

    <div class="card-body">
        <br>
        @include('components/alert')

        <form action="{{ route('homepage.update', $homepage->id)}}" method="POST">
            @csrf


            {{-- Reffer Text --}}
            <div class="mb-3">
                <label>Reffer Text</label>
                <input type="text" name="reffer_text" class="form-control"
                       value="{{ old('reffer_text', $homepage->reffer_text ?? '') }}">
            </div>

            {{-- Price Quote Title --}}
            <div class="mb-3">
                <label>Price Quote Title</label>
                <input type="text" name="price_quote_title" class="form-control"
                       value="{{ old('price_quote_title', $homepage->price_quote_title ?? '') }}">
            </div>

            {{-- Price Quote Description --}}
            <div class="mb-3">
                <label>Price Quote Description</label>
                <input type="text" name="price_quote_desc" class="form-control"
                       value="{{ old('price_quote_desc', $homepage->price_quote_desc ?? '') }}">
            </div>

            {{-- Price Quote Button --}}
            <div class="mb-3">
                <label>Price Quote Button</label>
                <input type="text" name="price_quote_button" class="form-control"
                       value="{{ old('price_quote_button', $homepage->price_quote_button ?? '') }}">
            </div>

            {{-- Hero Title --}}
            <div class="mb-3">
                <label>Hero Title</label>
                <input type="text" name="hero_title" class="form-control"
                       value="{{ old('hero_title', $homepage->hero_title ?? '') }}">
            </div>

            {{-- Hero Desc --}}
            <div class="mb-3">
                <label>Hero Description</label>
                <input type="text" name="hero_desc" class="form-control"
                       value="{{ old('hero_desc', $homepage->hero_desc ?? '') }}">
            </div>

            {{-- Hero Button --}}
            <div class="mb-3">
                <label>Hero Button</label>
                <input type="text" name="hero_button" class="form-control"
                       value="{{ old('hero_button', $homepage->hero_button ?? '') }}">
            </div>

            {{-- Service Title --}}
            <div class="mb-3">
                <label>Service Title</label>
                <input type="text" name="service_title" class="form-control"
                       value="{{ old('service_title', $homepage->service_title ?? '') }}">
            </div>

            {{-- Service Desc --}}
            <div class="mb-3">
                <label>Service Description</label>
                <input type="text" name="service_desc" class="form-control"
                       value="{{ old('service_desc', $homepage->service_desc ?? '') }}">
            </div>

            {{-- Service End --}}
            <div class="mb-3">
                <label>Service End</label>
                <input type="text" name="service_end" class="form-control"
                       value="{{ old('service_end', $homepage->service_end ?? '') }}">
            </div>

            {{-- Rush Title --}}
            <div class="mb-3">
                <label>Rush Title</label>
                <input type="text" name="rush_title" class="form-control"
                       value="{{ old('rush_title', $homepage->rush_title ?? '') }}">
            </div>

            {{-- Rush Desc --}}
            <div class="mb-3">
                <label>Rush Description</label>
                <input type="text" name="rush_desc" class="form-control"
                       value="{{ old('rush_desc', $homepage->rush_desc ?? '') }}">
            </div>

            {{-- Review Title --}}
            <div class="mb-3">
                <label>Review Title</label>
                <input type="text" name="review_title" class="form-control"
                       value="{{ old('review_title', $homepage->review_title ?? '') }}">
            </div>

            {{-- Review Desc --}}
            <div class="mb-3">
                <label>Review Description</label>
                <input type="text" name="review_desc" class="form-control"
                       value="{{ old('review_desc', $homepage->review_desc ?? '') }}">
            </div>

            {{-- Article Title --}}
            <div class="mb-3">
                <label>Article Title</label>
                <input type="text" name="artical_title" class="form-control"
                       value="{{ old('artical_title', $homepage->artical_title ?? '') }}">
            </div>

            {{-- Article Desc --}}
            <div class="mb-3">
                <label>Article Description</label>
                <input type="text" name="artical_desc" class="form-control"
                       value="{{ old('artical_desc', $homepage->artical_desc ?? '') }}">
            </div>

            <button type="submit" class="btn btn-success mt-3">
                {{ isset($homepage) ? 'Update' : 'Save' }}
            </button>

        </form>
    </div>
</div>
@endsection
