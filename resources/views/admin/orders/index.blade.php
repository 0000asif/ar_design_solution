@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>Design Orders</h5>
  </div>
  <div class="card-body">
    <table class="table table-bordered align-middle" id="dt-responsive">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Design</th>
          <th>Customer</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Amount</th>
          <th>Transaction ID</th>
          <th>Payments</th>
          <th>Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($orders as $order)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $order->design->title ?? 'N/A' }}</td>
          <td>{{ $order->name }}</td>
          <td>{{ $order->email }}</td>
          <td>{{ $order->phone }}</td>
          <td>{{ number_format($order->amount, 2) }} BDT</td>
          <td>{{ $order->transaction_id }}</td>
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
          <td>{{ $order->created_at->format('d M Y h:i A') }}</td>
          <td>
            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary">View</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection