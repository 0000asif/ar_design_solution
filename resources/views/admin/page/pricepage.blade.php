@extends('admin.masterAdmin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>{{ isset($pricePage) ? 'Edit Price Page' : 'Add Price Page' }}</h5>
    </div>

    <div class="card-body">
        <br>
        @include('components.alert')

        <form action="{{ route('pricepage.update', $pricePage->id)  }}" method="POST">
            @csrf

            {{-- Hero Title --}}
            <div class="mb-3">
                <label>Hero Title</label>
                <input type="text" name="hero_title" class="form-control"
                       value="{{ old('hero_title', $pricePage->hero_title ?? '') }}">
            </div>

            {{-- Hero Description --}}
            <div class="mb-3">
                <label>Hero Description</label>
                <input type="text" name="hero_desc" class="form-control"
                       value="{{ old('hero_desc', $pricePage->hero_desc ?? '') }}">
            </div>

            {{-- Pricing Title --}}
            <div class="mb-3">
                <label>Pricing Title</label>
                <input type="text" name="pricing_title" class="form-control"
                       value="{{ old('pricing_title', $pricePage->pricing_title ?? '') }}">
            </div>

            {{-- Pricing Subtitle --}}
            <div class="mb-3">
                <label>Pricing Subtitle</label>
                <input type="text" name="pricing_subtitle" class="form-control"
                       value="{{ old('pricing_subtitle', $pricePage->pricing_subtitle ?? '') }}">
            </div>

            {{-- Project Details Text --}}
            <div class="mb-3">
                <label>Project Details Text</label>
                <input type="text" name="project_details_text" class="form-control"
                       value="{{ old('project_details_text', $pricePage->project_details_text ?? '') }}">
            </div>

            {{-- Project Details Subtitle --}}
            <div class="mb-3">
                <label>Project Details Subtitle</label>
                <input type="text" name="project_details_subtitle" class="form-control"
                       value="{{ old('project_details_subtitle', $pricePage->project_details_subtitle ?? '') }}">
            </div>

            <button type="submit" class="btn btn-success mt-3">
                {{ isset($pricePage) ? 'Update' : 'Save' }}
            </button>

        </form>
    </div>
</div>
@endsection
