@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>Hero Sections</h5>
    <a href="{{ route('hero.create') }}" class="btn btn-primary">+ Add Hero</a>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Button Text</th>
            <th>Type</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($heroes as $index => $hero)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $hero->title }}</td>
            <td>{{ Str::limit($hero->description, 70) }}</td>
            <td>{{ $hero->button_text ?? '-' }}</td>
            <td>{{ $hero->type }}</td>
            <td>
              <a href="{{ route('hero.edit', $hero->id) }}" class="btn btn-sm btn-warning">Edit</a>

              <form action="{{ route('hero.destroy', $hero->id) }}" method="POST" style="display:inline-block;"
                onsubmit="return confirm('Are you sure you want to delete this hero section?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center text-muted">No hero sections found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</div>
@endsection