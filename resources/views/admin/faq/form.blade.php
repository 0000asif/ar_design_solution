@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>{{ isset($faq) ? 'Edit FAQ' : 'Add FAQ' }}</h5>
  </div>

  <div class="card-body">
    <br>
    @include('components/alert')
    <form action="{{ isset($faq) ? route('faq.update', $faq->id) : route('faq.store') }}" method="POST">
      @csrf
      @if (isset($faq))
      @method('PUT')
      @endif
      @if (!isset($faq))

      <input type="hidden" name="type" value="{{ request()->query('type') }}">
      @endif


      {{-- Question --}}
      <div class="mb-3">
        <label>Question</label>
        <input type="text" name="question" class="form-control" value="{{ old('question', $faq->question ?? '') }}"
          required>
      </div>

      {{-- Answer --}}
      <div class="mb-3">
        <label>Answer</label>
        <textarea name="answer" class="form-control" rows="4"
          required>{{ old('answer', $faq->answer ?? '') }}</textarea>
      </div>


      <button type="submit" class="btn btn-success mt-3">
        {{ isset($faq) ? 'Update' : 'Save' }}
      </button>
    </form>
  </div>
</div>
@endsection