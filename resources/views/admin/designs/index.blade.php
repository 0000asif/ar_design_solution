@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="box-title">Designs</h5>
    <a href="{{ route('designs.create') }}" class="btn btn-primary btn-sm">
      <i class="fa fa-plus-circle mr-1"></i> Add Design
    </a>
  </div>

  <div class="card-body">
    @include('components.alert')
    <div class="table-responsive">
      <table class="table table-bordered w-100" id="dt-responsive">
        <thead class="thead-light">
          <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Category</th>
            <th>Title</th>
            <th>Short Description</th>
            <th>Price</th>
            <th>Discount</th>
            <th>Image</th>
            <th>Action</th>
          </tr>
        </thead>

        <tbody>
          @forelse ($designs as $design)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $design->created_at->format('Y-m-d') }}</td>
            <td>{{ $design->category->name ?? 'N/A' }}</td>
            <td>{{ $design->title }}</td>
            <td>{{ Str::limit($design->short_description, 50) }}</td>
            <td>{{ number_format($design->price, 2) }}</td>
            <td>
              @if ($design->dis_price > 0)
              {{ number_format($design->dis_price, 2) }}
              @else
              <span class="text-muted">—</span>
              @endif
            </td>
            <td>
              <img src="{{ asset($design->image) }}" width="80" alt="Design Image">
            </td>
            <td>
              <a class="btn btn-sm btn-primary" href="{{ route('designs.edit', $design->id) }}">
                <i class="fa fa-edit"></i>
              </a>

              <form action="{{ route('designs.destroy', $design->id) }}" method="POST" class="d-inline-block"
                onsubmit="return confirm('Are you sure you want to delete this design?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center text-muted">No designs found</td>
          </tr>
          @endforelse
        </tbody>

      </table>
    </div>
  </div>
</div>
@endsection