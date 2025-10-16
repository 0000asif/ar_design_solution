@extends('admin.masterAdmin')

@section('content')
<!-- BEGIN: Page content-->
<div>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="box-title">Categories</h5>
      <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addCategoryModal">
        <i class="fa fa-plus-circle mr-1"></i> Add Category
      </button>
    </div>
    <div class="card-body">
      @include('components.alert')

      <div class="table-responsive">
        <table class="table table-bordered w-100" id="dt-responsive">
          <thead class="thead-light">
            <tr>
              <th>SL</th>
              <th>Name</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($categories as $index => $category)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ ucfirst($category->name) }}</td>
              <td>

                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline-block"
                  onsubmit="return confirm('Are you sure you want to delete this category?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="3" class="text-center">No categories found.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Category Modal (Bootstrap 4 Compatible) -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" role="dialog" aria-labelledby="addCategoryModalLabel"
  aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="addCategoryForm" action="{{ route('categories.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label for="categoryName">Category Name</label>
          <input type="text" name="name" id="categoryName" class="form-control" placeholder="Enter category name"
            required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Category</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('script')
<script>
  $(document).ready(function() {
            $('#addCategoryForm').submit(function(e) {
                e.preventDefault();

                formdata = $(this).serialize();

                $.ajax({
                    url: $(this).attr('action'),
                    type: $(this).attr('method'),
                    data: formdata,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: "Success",
                                text: response.message,
                                icon: "success"
                            });

                            $('#addCategoryModal').modal('hide');
                            window.location.reload();
                        } else {
                            Swal.fire("Error!", response.message, "error");
                            $('#addCategoryModal').modal('hide');
                            window.location.reload();
                        }
                    }

                });
            })
        });
</script>
@endsection