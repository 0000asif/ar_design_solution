@extends('admin.masterAdmin')

@section('content')
<div>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="box-title">Hours</h5>
      <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addHourModal">
        <i class="fa fa-plus-circle mr-1"></i> Add Hour
      </button>
    </div>
    <div class="card-body">
      @include('components.alert')

      <div class="table-responsive">
        <table class="table table-bordered w-100" id="dt-responsive">
          <thead class="thead-light">
            <tr>
              <th>SL</th>
              <th>Day</th>
              <th>Time</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($hours as $index => $hour)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ ucfirst($hour->day) }}</td>
              <td>{{ $hour->time }}</td>
              <td>
                <form action="{{ route('hours.destroy', $hour->id) }}" method="POST" class="d-inline-block"
                  onsubmit="return confirm('Are you sure you want to delete this hour?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="4" class="text-center">No hours found.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Hour Modal -->
<div class="modal fade" id="addHourModal" tabindex="-1" role="dialog" aria-labelledby="addHourModalLabel"
  aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="addHourForm" action="{{ route('hours.store') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title" id="addHourModalLabel">Add New Hour</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <div class="form-group">
          <label for="day">Day</label>
          <input type="text" name="day" id="day" class="form-control" placeholder="Enter day" required>
        </div>

        <div class="form-group">
          <label for="time">Time</label>
          <input type="text" name="time" id="time" class="form-control" placeholder="Enter time" required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">Add Hour</button>
      </div>
    </form>
  </div>
</div>
@endsection

@section('script')
<script>
  $(document).ready(function() {
            $('#addHourForm').submit(function(e) {
                e.preventDefault();

                $.ajax({
                    url: $(this).attr('action'),
                    type: $(this).attr('method'),
                    data: $(this).serialize(),
                    success: function(response) {
                        Swal.fire({
                            title: "Success",
                            text: response.message,
                            icon: "success"
                        });

                        $('#addHourModal').modal('hide');
                        window.location.reload();
                    },
                    error: function(xhr) {
                        let response = xhr.responseJSON;
                        Swal.fire("Error!", response?.message || "Something went wrong.", "error");
                        $('#addHourModal').modal('hide');
                        window.location.reload();
                    }
                });
            });
        });
</script>
@endsection