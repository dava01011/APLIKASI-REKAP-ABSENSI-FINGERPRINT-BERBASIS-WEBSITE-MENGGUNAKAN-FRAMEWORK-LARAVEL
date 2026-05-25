<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Absensi')</title>

    <!-- Bootstrap & Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



    <!-- Custom CSS (ambil dari public/css) -->

<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="{{ asset('css/header.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">


    @yield('styles')
</head>
<body>
    <div class="app-container">


        <!-- Main Content Area -->

                    <!-- Sidebar -->
        @include('layouts.sidebar')
        <div class="app-main">
            <!-- Header -->
            @include('layouts.header')



            <!-- Content -->
            <div class="app-content">
                @yield('content')
            </div>
        </div>
    </div>
    <!-- Komponen Notifikasi Real-time -->
@include('components.realtime_notification')
<!-- Modal Progress Enroll -->
@include('components.enroll_progress_modal')
@include('admin.modal.modal_logout')


    <!-- Mobile overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>


    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS (ambil dari public/js) -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/sidebar.js') }}"></script>
    @include('components.confirm-modal')
    <script src="{{ asset('js/comfirml.js') }}"></script>


    <script>
function confirmAction(message, form) {
    event.preventDefault();
    Swal.fire({
        title: "Konfirmasi",
        text: message,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak"
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
}
</script>

    @yield('scripts')
</body>
</html>
