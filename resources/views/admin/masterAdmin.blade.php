{{--
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="admin template, bootstrap admin, dashboard">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin | Dashboard</title>

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" media="all">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/feather-icons/feather.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/themify-icons/themify-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/line-awesome/css/line-awesome.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />

    <!-- Vendor Styles -->
    <link href="{{ asset('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css') }}"
        rel="stylesheet" />
    <link
        href="{{ asset('admin/assets/vendors/smalot-bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css') }}"
        rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/animate.css/animate.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/multiselect/css/multi-select.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/css/app.min.css') }}" rel="stylesheet" />

    <!-- External Styles -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Summernote -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.css" rel="stylesheet">

    @stack('css')

    <style>
        .card-header {
            background: gainsboro;
        }

        .tasks-list>li {
            padding: .8rem 1.5rem;
        }

        .task-actions {
            display: none;
            position: absolute;
            right: 20px;
            top: 50%;
            margin-top: -15px;
        }

        .tasks-list>li:hover .task-actions {
            display: block;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <div class="content-wrapper">
            @include('admin.sidebar')

            <div class="content-area">
                @include('admin.header')
                <div class="page-content fade-in-up">
                    @yield('content')
                </div>

                <footer class="page-footer flexbox">
                    <div class="text-muted">
                        {{ date('Y') }} © <strong>copyrights</strong>. All rights reserved
                    </div>
                    <a class="btn btn-primary btn-rounded" href="https://facebook.com/mdasifraj.moyna" target="_blank">
                        Design & Developed By MD ASIF HOSSAIN
                    </a>
                </footer>
            </div>
        </div>
    </div>

    <!-- Page Backdrops -->
    <div class="sidenav-backdrop backdrop"></div>
    <div class="preloader-backdrop">
        <div class="page-preloader">Loading</div>
    </div>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

    <!-- Core Vendors -->
    <script src="{{ asset('admin/assets/vendors/DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/metismenu/dist/metisMenu.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/perfect-scrollbar/dist/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script
        src="{{ asset('admin/assets/vendors/smalot-bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js') }}">
    </script>
    <script src="{{ asset('admin/assets/vendors/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/multiselect/js/jquery.multi-select.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.js"></script>

    <!-- App Script -->
    <script src="{{ asset('admin/assets/js/app.min.js') }}"></script>

    <script>
        $(function() {
            // Set CSRF token
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            // Select2
            $(".select2_demo").select2();
            $("#select2_placeholder").select2({ placeholder: "Select a state", allowClear: true });
            $("#select2_hide_search").select2({ minimumResultsForSearch: Infinity });

            // DataTable
            $('#dt-responsive').DataTable({ responsive: true });

            // Date Picker
            $(".datetimepicker_5").datetimepicker({
                todayHighlight: true,
                autoclose: true,
                startView: 2,
                minView: 2,
                format: "dd-mm-yyyy",
            });

            $("#datetimepicker_1, #datetimepicker_2").datetimepicker({
                todayHighlight: true,
                autoclose: true,
                startView: 2,
                minView: 1,
                format: "dd-mm-yyyy hh:ii",
            });
        });
    </script>

    @yield('script')
</body>

</html> --}}


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="keywords" content="admin template, bootstrap admin, dashboard">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin | Dashboard</title>

    <!-- Fonts & Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" media="all">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/feather-icons/feather.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/themify-icons/themify-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/line-awesome/css/line-awesome.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />

    <!-- Vendor Styles -->
    <link href="{{ asset('admin/assets/vendors/DataTables/datatables.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/bootstrap-datepicker/dist/css/bootstrap-datepicker3.min.css') }}"
        rel="stylesheet" />
    <link
        href="{{ asset('admin/assets/vendors/smalot-bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css') }}"
        rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/jvectormap/jquery-jvectormap-2.0.3.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/animate.css/animate.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/select2/dist/css/select2.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/vendors/multiselect/css/multi-select.css') }}" rel="stylesheet" />
    <link href="{{ asset('admin/assets/css/app.min.css') }}" rel="stylesheet" />

    <!-- External Styles -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Summernote -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.css" rel="stylesheet">

    @stack('css')

    <style>
        .card-header {
            background: gainsboro;
        }

        .tasks-list>li {
            padding: .8rem 1.5rem;
        }

        .task-actions {
            display: none;
            position: absolute;
            right: 20px;
            top: 50%;
            margin-top: -15px;
        }

        .tasks-list>li:hover .task-actions {
            display: block;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <div class="content-wrapper">
            @include('admin.sidebar')

            <div class="content-area">
                @include('admin.header')
                <div class="page-content fade-in-up">
                    @yield('content')
                </div>

                <footer class="page-footer flexbox">
                    <div class="text-muted">
                        {{ date('Y') }} © <strong>copyrights</strong>. All rights reserved
                    </div>
                    <a class="btn btn-primary btn-rounded" href="https://facebook.com/mdasifraj.moyna" target="_blank">
                        Design & Developed By MD ASIF HOSSAIN
                    </a>
                </footer>
            </div>
        </div>
    </div>

    <!-- Page Backdrops -->
    <div class="sidenav-backdrop backdrop"></div>
    <div class="preloader-backdrop">
        <div class="page-preloader">Loading</div>
    </div>

    <!-- Core JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>

    <!-- Vendor Scripts -->
    <script src="{{ asset('admin/assets/vendors/DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/metismenu/dist/metisMenu.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/perfect-scrollbar/dist/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/moment/min/moment.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
    <script
        src="{{ asset('admin/assets/vendors/smalot-bootstrap-datetimepicker/js/bootstrap-datetimepicker.min.js') }}">
    </script>
    <script src="{{ asset('admin/assets/vendors/select2/dist/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/multiselect/js/jquery.multi-select.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.6/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote-bs4.min.js"></script>

    <!-- App Script -->
    <script src="{{ asset('admin/assets/js/app.min.js') }}"></script>

    <script>
        $(function() {
            // Set CSRF token
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            // Select2
            $(".select2_demo").select2();
            $("#select2_placeholder").select2({ placeholder: "Select a state", allowClear: true });
            $("#select2_hide_search").select2({ minimumResultsForSearch: Infinity });

            // DataTable
            $('#dt-responsive').DataTable({ responsive: true });

            // Date Picker
            $(".datetimepicker_5").datetimepicker({
                todayHighlight: true,
                autoclose: true,
                startView: 2,
                minView: 2,
                format: "dd-mm-yyyy",
            });

            $("#datetimepicker_1, #datetimepicker_2").datetimepicker({
                todayHighlight: true,
                autoclose: true,
                startView: 2,
                minView: 1,
                format: "dd-mm-yyyy hh:ii",
            });

            // ✅ Initialize Summernote
            $('#summernote').summernote({
                placeholder: 'Write something...',
                tabsize: 2,
                height: 200
            });

            // Fix toolbar dropdown
            $('.note-toolbar .dropdown-toggle').dropdown();
        });
    </script>

    @yield('script')
</body>

</html>