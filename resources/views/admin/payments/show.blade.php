@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>Order Details - #{{ $payment->id }}</h5>
    <a href="{{ route('payments.index') }}" class="btn btn-sm btn-secondary">← Back</a>
  </div>

  <div class="card-body">
    @include('components.alert')
    <table class="table table-bordered">
      <tr>
        <th>Client Name</th>
        <td>{{ $payment->first_name }} {{ $payment->last_name }}</td>
      </tr>
      <tr>
        <th>Email</th>
        <td>{{ $payment->email }}</td>
      </tr>
      <tr>
        <th>Phone</th>
        <td>{{ $payment->phone }}</td>
      </tr>
      <tr>
        <th>Address</th>
        <td>{{ $payment->address }}</td>
      </tr>
      <tr>
        <th>Square Footage</th>
        <td>{{ $payment->square_footage }}</td>
      </tr>
      <tr>
        <th>Services</th>
        <td>
          @php
          // Decode JSON if needed
          $services = json_decode($payment->services, true);

          // If still a string, split by comma
          if (is_string($services)) {
          $services = explode(',', $services);
          }

          // Clean up extra spaces
          $services = array_map('trim', $services);
          @endphp

          @foreach($services as $service)
          <span class="badge badge-success">{{ $service }}</span>
          @endforeach
        </td>
      </tr>
      <tr>
        <th>Amount</th>
        <td>{{ number_format($payment->amount, 2) }} BDT</td>
      </tr>
      <tr>
        <th>Transaction ID</th>
        <td>{{ $payment->transaction_id }}</td>
      </tr>
      <tr>
        <th>Payment Status</th>
        <td>
          @if($payment->status == 'paid')
          <span class="badge bg-success">Paid</span>
          @elseif($payment->status == 'failed')
          <span class="badge bg-danger">Failed</span>
          @elseif($payment->status == 'cancel')
          <span class="badge bg-secondary">Cancelled</span>
          @else
          <span class="badge bg-warning text-dark">Pending</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Order Status</th>
        <td>
          @if($payment->order_status == 'success')
          <span class="badge bg-success">Success</span>
          @elseif($payment->order_status == 'failed')
          <span class="badge bg-danger">Failed</span>
          @elseif($payment->order_status == 'cancel')
          <span class="badge bg-secondary">Cancelled</span>
          @elseif($payment->order_status == 'delivery')
          <span class="badge bg-secondary">Delivery</span>
          @else
          <span class="badge bg-warning text-dark">Pending</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Date</th>
        <td>{{ $payment->created_at->format('d M Y h:i A') }}</td>
      </tr>
      <tr>
        <th>Floor Plan</th>
        <td>
          <a href="{{ asset('public/'.$payment->floor_plan) }}" target="_blank" class="btn btn-primary">Show File</a>

          <a href="{{ asset('public/'.$payment->floor_plan) }}" download class="btn btn-success">Download</a>

        </td>
      </tr>
      <tr>
        <th>Others File</th>
        <td>
          <a href="{{ asset('public/'.$payment->others) }}" target="_blank" class="btn btn-primary">Show File</a>

          <a href="{{ asset('public/'.$payment->others) }}" download class="btn btn-success">Download</a>

        </td>
      </tr>
    </table>
  </div>

  <div class="card-footer">
    <h3 class="mb-3">Update Order Status</h3>
    <form action="{{ route('payments.updateStatus', $payment->id) }}" method="POST" class="row g-2">
      @csrf
      <div class="col-md-4">
        <select name="order_status" class="form-control">
          <option value="pending" {{ $payment->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="success" {{ $payment->order_status == 'success' ? 'selected' : '' }}>success</option>
          <option value="delivery" {{ $payment->order_status == 'delivery' ? 'selected' : '' }}>success</option>
          <option value="failed" {{ $payment->order_status == 'failed' ? 'selected' : '' }}>Failed</option>
          <option value="cancel" {{ $payment->order_status == 'cancel' ? 'selected' : '' }}>Cancelled</option>
        </select>
      </div>


      <div class="col-md-4">
        <button type="submit" class="btn btn-primary">Update Status</button>
      </div>
    </form>
  </div>
</div>
@endsection