<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Koleksi Buku')</title>
    
    <!-- STYLE GLOBAL -->
    <link rel="stylesheet" href="{{ asset('template/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('template/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('template/images/favicon.png') }}" />
    
    <!-- STYLE PAGE -->
    @stack('styles')
</head>
<body>
    <div class="container-scroller">
        
        <!-- NAVBAR -->
        @include('layouts.partials.navbar')
        
        <div class="container-fluid page-body-wrapper">
            
            <!-- SIDEBAR -->
            @include('layouts.partials.sidebar')
            
            <!-- CONTENT -->
            <div class="main-panel">
                <div class="content-wrapper">
                    @yield('content')
                </div>
                
                <!-- FOOTER -->
                @include('layouts.partials.footer')
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT GLOBAL -->
    <script src="{{ asset('template/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('template/js/off-canvas.js') }}"></script>
    <script src="{{ asset('template/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('template/js/misc.js') }}"></script>
    
    <!-- JAVASCRIPT PAGE -->
    @stack('scripts')
</body>
</html>