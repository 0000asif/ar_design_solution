@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>Order Details - #{{ $order->id }}</h5>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-secondary">← Back</a>
  </div>

  <div class="card-body">
    @include('components.alert')
    <table class="table table-bordered">
      <tr>
        <th>Design</th>
        <td>{{ $order->design->title ?? 'N/A' }}</td>
      </tr>
      <tr>
        <th>Name</th>
        <td>{{ $order->name }}</td>
      </tr>
      <tr>
        <th>Email</th>
        <td>{{ $order->email }}</td>
      </tr>
      <tr>
        <th>Phone</th>
        <td>{{ $order->phone }}</td>
      </tr>
      <tr>
        <th>Address</th>
        <td>{{ $order->address }}</td>
      </tr>
      <tr>
        <th>Amount</th>
        <td>{{ number_format($order->amount, 2) }} BDT</td>
      </tr>
      <tr>
        <th>Transaction ID</th>
        <td>{{ $order->transaction_id }}</td>
      </tr>
      <tr>
        <th>Payment Status</th>
        <td>
          @if($order->status == 'paid')
          <span class="badge bg-success">Paid</span>
          @elseif($order->status == 'failed')
          <span class="badge bg-danger">Failed</span>
          @elseif($order->status == 'cancel')
          <span class="badge bg-secondary">Cancelled</span>
          @else
          <span class="badge bg-warning text-dark">Pending</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Order Status</th>
        <td>
          @if($order->order_status == 'success')
          <span class="badge bg-success">Success</span>
          @elseif($order->order_status == 'failed')
          <span class="badge bg-danger">Failed</span>
          @elseif($order->order_status == 'cancel')
          <span class="badge bg-secondary">Cancelled</span>
          @elseif($order->order_status == 'delivery')
          <span class="badge bg-secondary">Delivery</span>
          @else
          <span class="badge bg-warning text-dark">Pending</span>
          @endif
        </td>
      </tr>
      <tr>
        <th>Date</th>
        <td>{{ $order->created_at->format('d M Y h:i A') }}</td>
      </tr>
    </table>
  </div>

  <div class="card-footer">
    <h3 class="mb-3">Update Order Status</h3>
    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="row g-2">
      @csrf
      <div class="col-md-4">
        <select name="order_status" class="form-control">
          <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="delivery" {{ $order->order_status == 'delivery' ? 'selected' : '' }}>Delivery</option>
          <option value="failed" {{ $order->order_status == 'failed' ? 'selected' : '' }}>Failed</option>
          <option value="success" {{ $order->order_status == 'success' ? 'selected' : '' }}>Success</option>
          <option value="cancel" {{ $order->order_status == 'cancel' ? 'selected' : '' }}>Cancelled</option>
        </select>
      </div>



      <div class="col-md-4">
        <button type="submit" class="btn btn-primary">Update Status</button>
      </div>
    </form>
  </div>
</div>
@endsection