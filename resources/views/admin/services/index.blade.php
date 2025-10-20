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
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>

        <tbody>
          @foreach ($services as $index => $service)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>
              @if ($service->image)
              <img src="{{ asset($service->image) }}" alt="Service Image" width="70" class="rounded">
              @else
              <span class="text-muted">No Image</span>
              @endif
            </td>
            <td>{{ $service->name }}</td>
            <td>{{ $service->slug }}</td>
            <td>{{ $service->type }}</td>
            <td>{{ Str::limit($service->description, 60) }}</td>
            <td>
              <!-- ✅ Active / Inactive Button -->
              @if ($service->is_active)
              <button type="button" class="btn btn-sm btn-success toggleStatusBtn" data-id="{{ $service->id }}"
                data-status="1">
                Active
              </button>
              @else
              <button type="button" class="btn btn-sm btn-secondary toggleStatusBtn" data-id="{{ $service->id }}"
                data-status="0">
                Inactive
              </button>
              @endif
            </td>
            <td>
              <a href="{{ route('service.edit', $service->id) }}" class="btn btn-sm btn-info">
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
          @endforeach
        </tbody>
        {{-- <tbody>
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
              <a href="{{ route('service.edit', $service->id) }}" class="btn btn-sm btn-info">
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
        </tbody> --}}
      </table>
    </div>

  </div>
</div>
@endsection

@section('script')
<script>
  $(document).on('click', '.toggleStatusBtn', function() {
        let btn = $(this);
        let serviceId = btn.data('id');
        let currentStatus = btn.data('status');

        $.ajax({
            url: "{{ route('service.toggleStatus') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: serviceId
            },
            success: function(response) {
                if (response.status === true) {
                    if (response.is_active) {
                        btn.removeClass('btn-secondary').addClass('btn-success').text('Active');
                        btn.data('status', 1);
                    } else {
                        btn.removeClass('btn-success').addClass('btn-secondary').text('Inactive');
                        btn.data('status', 0);
                    }
                    Swal.fire('Success', response.message, 'success');
                }
            },
            error: function() {
                Swal.fire('Error', 'Failed to update status.', 'error');
            }
        });
    });
</script>
@endsection