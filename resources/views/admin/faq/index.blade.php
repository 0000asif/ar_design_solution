@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>FAQs</h5>
    <a href="{{ route('faq.create', ['type' => $type]) }}" class="btn btn-primary">+ Add FAQ</a>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered w-100" id="dt-responsive">

        <thead class="thead-light">
          <tr>
            <th>#</th>
            <th>Question</th>
            <th>Answer</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($faqs as $index => $faq)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ Str::limit($faq->question, 80) }}</td>
            <td>{{ Str::limit($faq->answer, 100) }}</td>
            <td>
              <a href="{{ route('faq.edit', $faq->id ) }}" class="btn btn-sm btn-warning">Edit</a>
              <form action="{{ route('faq.destroy', $faq->id) }}" method="POST" style="display:inline-block;"
                onsubmit="return confirm('Are you sure you want to delete this FAQ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center text-muted">No FAQs found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>


  </div>
</div>
@endsection