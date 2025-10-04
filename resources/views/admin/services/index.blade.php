@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>services</h5>
    <a href="{{ route('service.create') }}" class="btn btn-primary">+ Add service</a>
  </div>

  <div class="card-body">
    <br>
    @include('components/alert')
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Type</th>
            <th>Description</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($services as $index => $service)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>
              @if ($service->image)
              <img src="{{ asset( $service->image) }}" alt="service Image" width="70" class="rounded">
              @else
              <span class="text-muted">No Image</span>
              @endif
            </td>
            <td>{{ $service->name }}</td>
            <td>{{ $service->slug }}</td>
            <td>{{ $service->type }}</td>
            <td>{{ Str::limit($service->description, 60) }}</td>
            <td>
              <a href="{{ route('service.edit', $service->id) }}" class="btn btn-sm btn-warning">
                Edit
              </a>

              <form action="{{ route('service.destroy', $service->id) }}" method="POST" style="display:inline-block;"
                onsubmit="return confirm('Are you sure you want to delete this service?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">
                  Delete
                </button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center text-muted">No services found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</div>
@endsection