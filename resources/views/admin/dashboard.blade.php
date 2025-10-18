@extends('admin.masterAdmin')
@section('content')

<!-- BEGIN: Page heading-->
<div class="page-heading">
    <div class="page-breadcrumb">
        <h1 class="page-title">Welcome to Admin Dashboard</h1><br>
    </div>
</div>
<!-- END: Page heading-->

<!-- BEGIN: Page content-->
<div class="container text-center mt-5">
    <div class="card shadow-lg border-0 rounded-4 p-5 bg-light">
        <div class="card-body">
            <div class="mb-4">
                <i class="ti-dashboard display-3 text-primary"></i>
            </div>
            <h2 class="fw-bold text-dark mb-3">Welcome to Admin Dashboard</h2>
            <p class="text-muted fs-5">
                You can modify and manage your website from here.
                Use the navigation menu to access different sections of the admin panel.
            </p>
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
<!-- END: Page content-->

@endsection