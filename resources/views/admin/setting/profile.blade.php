@extends('admin.masterAdmin')

@section('content')
<div class="container mt-4">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow">
        <div class="card-header">
          <h4 class="mb-0"><i class="fa fa-cog"></i> Account Settings</h4>
        </div>
        <div class="card-body">

          @include('components.alert')

          <form method="POST" action="{{ route('settings.updateprofile') }}">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
              <label for="email">Email Address</label>
              <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                class="form-control @error('email') is-invalid @enderror" required>
              @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <hr>

            <div class="form-group mb-3">
              <label for="current_password">Current Password</label>
              <input type="password" name="current_password"
                class="form-control @error('current_password') is-invalid @enderror" required>
              @error('current_password')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group mb-3">
              <label for="password">New Password</label>
              <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
              @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group mb-4">
              <label for="password_confirmation">Confirm New Password</label>
              <input type="password" name="password_confirmation" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">
              <i class="fa fa-save"></i> Update Settings
            </button>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection