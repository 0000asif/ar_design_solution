@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="box-title">Blogs</h5>
    <a href="{{ route('blogs.create') }}" class="btn btn-primary btn-sm">
      <i class="fa fa-plus-circle mr-1"></i> Add Blog
    </a>
  </div>

  <div class="card-body">
    @include('components.alert')

    <div class="table-responsive">
      <table class="table table-bordered w-100" id="dt-responsive">
        <thead class="thead-light">
          <tr>
            <th>SL</th>
            <th>Title</th>
            <th>Sub Title</th>
            <th>Image</th>
            <th>Short Description</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($blogs as $index => $blog)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $blog->title }}</td>
            <td>{{ $blog->sub_title }}</td>
            <td><img src="{{ asset($blog->image) }}" width="80" class="rounded"></td>
            <td>{{ $blog->short_description }}</td>
            <td>
              <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-sm btn-info">Edit</a>
              <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="d-inline-block"
                onsubmit="return confirm('Are you sure you want to delete this blog?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection