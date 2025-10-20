@php
$serviceSettings = App\Models\ServiceSetting::get();
@endphp

@extends('admin.masterAdmin')

@push('css')
<style>
    .service-toggle-card {
        background: #ffffff;
        border: 1px solid #e6e6e6;
        transition: all 0.3s ease;
    }

    .service-toggle-card:hover {
        background: #f8f9fa;
        border-color: #d1d1d1;
        transform: translateY(-3px);
    }

    .service-name {
        font-size: 15px;
        color: #333;
        text-transform: capitalize;
    }

    .form-check-input {
        width: 2.8em;
        height: 1.4em;
        cursor: pointer;
    }

    .form-check-input:checked {
        background-color: #007bff;
        border-color: #007bff;
    }

    @media (max-width: 576px) {
        .service-toggle-card {
            padding: 10px 15px;
        }

        .service-name {
            font-size: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="page-heading">
    <div class="page-breadcrumb">
        <h1 class="page-title">Welcome to Admin Dashboard</h1><br>
    </div>
</div>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-5 bg-light">
        <div class="card-body text-center">
            <div class="mb-4">
                <i class="ti-dashboard display-3 text-primary"></i>
            </div>
            <h2 class="fw-bold text-dark mb-3">Welcome to Admin Dashboard</h2>
            <p class="text-muted fs-5">
                You can turn services ON/OFF from here.
            </p>

            <div class="row justify-content-center mt-4">
                @foreach($serviceSettings as $service)
                <div class="col-md-4 col-lg-3 col-sm-6 mb-4">
                    <div
                        class="service-toggle-card d-flex justify-content-between align-items-center p-3 shadow-sm rounded-4">
                        <span class="service-name fw-semibold">{{ $service->name }}</span>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input toggle-service-switch" type="checkbox"
                                data-id="{{ $service->id }}" {{ $service->status ? 'checked' : '' }}>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4">
                <a href="{{ route('settings.index') }}" class="btn btn-primary btn-lg rounded-pill px-4 me-2">
                    <i class="ti-settings"></i> Go to Settings
                </a>
                <a href="{{ route('home') }}" target="_blank"
                    class="btn btn-outline-secondary btn-lg rounded-pill px-4">
                    <i class="ti-home"></i> Visit Website
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).on('change', '.toggle-service-switch', function() {
    let id = $(this).data('id');
    $.ajax({
        url: "{{ route('dashboard.toggle.service') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: id
        },
        success: function(response) {
            if(response.success){
                Swal.fire({
                    icon: 'success',
                    title: response.status ? 'Activated!' : 'Deactivated!',
                    timer: 1200,
                    showConfirmButton: false
                });
            }
        },
        error: function() {
            Swal.fire('Error', 'Unable to update status', 'error');
        }
    });
});
</script>
@endsection