@extends('admin.masterAdmin')

@section('content')
<div>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="box-title">Reviews</h5>
      <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addReviewModal">
        <i class="fa fa-plus-circle mr-1"></i> Add Review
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
              <th>Review</th>
              <th>Rating</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($reviews as $index => $review)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $review->name }}</td>
              <td>{{ $review->review }}</td>
              <td>{{ $review->star }}/5</td>
              <td>
                <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="d-inline-block"
                  onsubmit="return confirm('Are you sure you want to delete this review?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center">No reviews found.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Review Modal -->
<div class="modal fade" id="addReviewModal" tabindex="-1" role="dialog" aria-labelledby="addReviewModalLabel"
  aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="addReviewForm" action="{{ route('reviews.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="addReviewModalLabel">Add New Review</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label for="reviewName">Name</label>
          <input type="text" name="name" id="reviewName" class="form-control" placeholder="Enter name" required>
        </div>
        <div class="form-group">
          <label for="reviewText">Review</label>
          <textarea name="review" id="reviewText" class="form-control" rows="4" placeholder="Enter review text"
            required></textarea>
        </div>
        <div class="form-group">
          <label for="reviewRating">Rating (1–5)</label>
          <select name="star" id="reviewRating" class="form-control">
            <option value="">Select One</option>
            <option value="1">*</option>
            <option value="2">**</option>
            <option value="3">***</option>
            <option value="4">****</option>
            <option value="5">*****</option>
          </select>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Review</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('script')
<script>
  $(document).ready(function() {
    $('#addReviewForm').submit(function(e) {
        e.preventDefault();

        let formdata = $(this).serialize();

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
                    $('#addReviewModal').modal('hide');
                    window.location.reload();
                } else {
                    Swal.fire("Error!", response.message, "error");
                }
            },
            error: function(xhr) {
                Swal.fire("Error!", "Validation failed or server error.", "error");
            }
        });
    });
});
</script>
@endsection