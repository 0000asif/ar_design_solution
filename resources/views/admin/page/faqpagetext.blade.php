@extends('admin.masterAdmin')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>{{ isset($homepage) ? 'Edit Content' : 'Add Homepage Content' }}</h5>
    </div>

    <div class="card-body">
        <br>
        @include('components/alert')

        <form action="{{ route('homepage.update', $homepage->id)}}" method="POST">
            @csrf


            {{-- Reffer Text --}}
            <div class="mb-3">
                <label>FAQ Title</label>
                <input type="text" name="faq_title" class="form-control"
                       value="{{ old('faq_title', $homepage->faq_title ?? '') }}">
            </div>

            {{-- Price Quote Title --}}
            <div class="mb-3">
                <label>FAQ Sub Title</label>
                <input type="text" name="faq_subtitle" class="form-control"
                       value="{{ old('faq_subtitle', $homepage->faq_subtitle ?? '') }}">
            </div>

           

            <button type="submit" class="btn btn-success mt-3">
                {{ isset($homepage) ? 'Update' : 'Save' }}
            </button>

        </form>
    </div>
</div>
@endsection
