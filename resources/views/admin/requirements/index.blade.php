@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>Requirements List</h5>
    <a href="{{ route('requirement.create') }}" class="btn btn-primary">+ Add Requirement</a>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Type</th>
            <th>PDF</th>
            <th>Image</th>
            <th>Button</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($requirements as $index => $requirement)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $requirement->title }}</td>
            <td>{{ Str::limit($requirement->description, 50) }}</td>
            <td>{{ $requirement->type }}</td>
            <td>
              @if($requirement->pdf_file)
              <a href="{{ asset('uploads/requirements/pdfs/' . $requirement->pdf_file) }}" target="_blank">View</a>
              @else
              -
              @endif
            </td>
            <td>
              @if($requirement->image)
              <img src="{{ asset('uploads/requirements/images/' . $requirement->image) }}" width="50" class="rounded">
              @else
              -
              @endif
            </td>
            <td>{{ $requirement->button_text ?? '-' }}</td>
            <td>
              <a href="{{ route('requirement.edit', $requirement->id) }}" class="btn btn-sm btn-warning">Edit</a>
              <form action="{{ route('requirement.destroy', $requirement->id) }}" method="POST"
                style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this item?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center text-muted">No requirements found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</div>
@endsection