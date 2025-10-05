@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="box-title">Blogs</h5>
    <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addBlogModal">
      <i class="fa fa-plus-circle mr-1"></i> Add Blog
    </button>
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
          @forelse ($blogs as $index => $blog)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $blog->title }}</td>
            <td>{{ $blog->sub_title }}</td>
            <td><img src="{{ asset( $blog->image) }}" width="80" class="rounded"></td>
            <td>{{ $blog->short_description }}</td>
            <td>
              <button class="btn btn-sm btn-info editBlog" data-id="{{ $blog->id }}">Edit</button>
              <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="d-inline-block"
                onsubmit="return confirm('Are you sure you want to delete this blog?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center">No blogs found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Add Blog Modal -->
<div class="modal fade" id="addBlogModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <form id="addBlogForm" action="{{ route('blogs.store') }}" method="POST" enctype="multipart/form-data"
      class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add New Blog</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label>Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Sub Title</label>
          <input type="text" name="sub_title" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Image</label>
          <input type="file" name="image" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Short Description</label>
          <input type="text" name="short_description" class="form-control" required>
        </div>

        <!-- Add Blog Modal -->
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" id="addDescription" class="form-control" rows="6" required></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Blog</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Blog Modal -->
<div class="modal fade" id="editBlogModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <form id="editBlogForm" method="POST" enctype="multipart/form-data" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title">Edit Blog</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>

      <div class="modal-body">
        <input type="hidden" id="editBlogId">
        <div class="form-group">
          <label>Title</label>
          <input type="text" name="title" id="editTitle" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Sub Title</label>
          <input type="text" name="sub_title" id="editSubTitle" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Image</label>
          <input type="file" name="image" class="form-control">
          <img id="editImagePreview" src="" width="100" class="mt-2 rounded">
        </div>

        <div class="form-group">
          <label>Short Description</label>
          <input type="text" name="short_description" id="editShortDescription" class="form-control" required>
        </div>

        <!-- Edit Blog Modal -->
        <div class="form-group">
          <label>Description</label>
          <textarea name="description" id="editDescription" class="form-control" rows="6" required></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Update Blog</button>
      </div>
    </form>
  </div>
</div>
<script>
  $('#addDescription, #editDescription').summernote({
            placeholder: 'Write something...',
            tabsize: 2,
            height: 100
        });
        $('.dropdown-toggle').dropdown()
</script>

@endsection

@section('script')
<script>
  $(document).ready(function() {

    // Create Blog
    $('#addBlogForm').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire("Success", response.message, "success");
                $('#addBlogModal').modal('hide');
                window.location.reload();
            },
            error: function(xhr) {
                Swal.fire("Error", xhr.responseJSON?.message || "Something went wrong", "error");
            }
        });
    });

    // Edit Blog
    const editBlogUrl = "{{ url('blogs/:id/edit') }}";
    const blogRoutes = {
    update: "{{ route('blogs.update', ['blog' => ':id']) }}"
    };
    // Edit Blog - open modal
    $('.editBlog').click(function() {
        let id = $(this).data('id');
        const realUrl = editBlogUrl.replace(':id', id);
       $.get(realUrl, function(blog) {
            $('#editBlogId').val(blog.id);
            $('#editTitle').val(blog.title);
            $('#editSubTitle').val(blog.sub_title);
            $('#editShortDescription').val(blog.short_description);
            $('#editDescription').val(blog.description);
            $('#editImagePreview').attr('src',  blog.image);
            const updateUrl = blogRoutes.update.replace(':id', blog.id);
            $('#editBlogForm').attr('action', updateUrl);
            $('#editBlogModal').modal('show');
        });
    });

    // Update Blog
    $('#editBlogForm').submit(function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        let action = $(this).attr('action');

        $.ajax({
            url: action,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire("Updated!", response.message, "success");
                $('#editBlogModal').modal('hide');
                window.location.reload();
            },
            error: function(xhr) {
                Swal.fire("Error", xhr.responseJSON?.message || "Something went wrong", "error");
            }
        });
    });
});
</script>
@endsection