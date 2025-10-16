@extends('admin.masterAdmin')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>Client Payments</h5>
  </div>
  <div class="card-body">
    @include('components.alert')
    <div class="table-responsive">
      <table class="table table-bordered align-middle" id="dt-responsive">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Client Name</th>
            <th>Email</th>
            <th>Amount</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Transaction ID</th>
            <th>Payment</th>
            <Th>Action</Th>
          </tr>
        </thead>
        <tbody>
          @foreach($payments as $payment)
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
            <td>
              <a class="btn btn-sm btn-primary" href="{{ route('payments.show', $payment->id) }}">
                <i class="fa fa-eye"></i>
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection