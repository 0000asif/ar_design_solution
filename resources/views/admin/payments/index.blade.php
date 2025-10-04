@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>Client Payments</h5>
  </div>
  <div class="card-body">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Client Name</th>
          <th>Email</th>
          <th>Amount</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Transaction ID</th>
          <th>Status</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        @forelse($payments as $payment)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $payment->first_name }} {{ $payment->last_name }} </td>
          <td>{{ $payment->email }}</td>
          <td>{{ number_format($payment->amount, 2) }}</td>
          <td>{{ $payment->phone }}</td>
          <td>{{ $payment->address }}</td>

          <td>{{ $payment->transaction_id }}</td>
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
          <td>{{ $payment->created_at->format('d M Y h:i A') }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="text-center text-muted">No payments found</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection