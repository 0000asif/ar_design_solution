@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>Pricing Plans</h5>
    <a href="{{ route('pricing.create') }}" class="btn btn-primary">+ Add Pricing</a>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Title</th>
            <th>Price</th>
            <th>Features</th>
            <th>Type</th>
            <th>PDF</th>
            <th>Image</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pricings as $index => $pricing)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $pricing->title }}</td>
            <td>${{ number_format($pricing->price, 2) }}</td>
            <td>{{ Str::limit($pricing->features, 50) }}</td>
            <td>{{ $pricing->type }}</td>
            <td>
              @if($pricing->pdf_file)
              <a href="{{ asset('uploads/pricing_pdfs/' . $pricing->pdf_file) }}" target="_blank">View</a>
              @else
              -
              @endif
            </td>
            <td>
              @if($pricing->image)
              <img src="{{ asset('uploads/pricing_images/' . $pricing->image) }}" width="50" class="rounded">
              @else
              -
              @endif
            </td>
            <td>
              <a href="{{ route('pricing.edit', $pricing->id) }}" class="btn btn-sm btn-warning">Edit</a>
              <form action="{{ route('pricing.destroy', $pricing->id) }}" method="POST" style="display:inline-block;"
                onsubmit="return confirm('Are you sure you want to delete this plan?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center text-muted">No pricing plans found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>


  </div>
</div>
@endsection