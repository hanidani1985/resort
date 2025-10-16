<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <title>{{ config('app.name', 'Laravel') }} - {{ $title ?? ''}}</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="_token" content="{{ csrf_token() }}">

        <!-- Vendor styles -->
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/zwicon/zwicon.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/animate.css/animate.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/overlay-scrollbars/OverlayScrollbars.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/fullcalendar/core/main.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/fullcalendar/daygrid/main.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/select2/css/select2.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/flatpickr/flatpickr.css')}}">

        <!-- App styles -->
        <link rel="stylesheet" href="{{asset('admin/resources/css/app.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/css/custom_v_1_1.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/css/print.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/css/bootstrap-datetimepicker.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/css/bootstrap-glyphicons.min.css')}}" type="text/css" />
        {{ $head_extend ?? '' }}
    </head>

    <body data-sa-theme="{{auth()->user()->admin_theme}}">
        <main class="main">
            <x-load-spinner />
            <x-dashboard-header />
            <x-dashboard-sidebar />
            <x-dashboard-theme-select />
            <section class="content">
                {{ $slot }}
            </section>
            <x-dashboard-modals />
            <x-dashboard-footer />
        </main>

        <x-ie-alert />
        <!-- Javascript -->
        <!-- Vendors -->
        <script src="{{asset('admin/resources/vendors/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/popper.js/popper.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/bootstrap/js/bootstrap.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/overlay-scrollbars/jquery.overlayScrollbars.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/flot/jquery.flot.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/flot/jquery.flot.resize.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/flot/flot.curvedlines/curvedLines.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/peity/jquery.peity.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/jqvmap/jquery.vmap.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/jqvmap/maps/jquery.vmap.world.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/jquery.easy-pie-chart/jquery.easypiechart.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/fullcalendar/core/main.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/fullcalendar/interaction/main.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/fullcalendar/daygrid/main.min.js')}}"></script>

        <!-- App functions and actions -->
        <script src="{{asset('admin/resources/js/app.min.js')}}"></script>
        <script src="{{asset('admin/resources/js/bootstrap-datetimepicker.min.js')}}"></script>
        <script src="{{asset('admin/resources/js/locales/bootstrap-datetimepicker.hu.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/flatpickr/flatpickr.js')}}"></script>
        <script src="{{asset('admin/resources/js/custom.js?v=1.3')}}"></script>
        <script src="{{asset('admin/resources/js/charts.js?v=1.01')}}"></script>
        <script src="{{asset('admin/resources/vendors/select2/js/select2.full.js')}}"></script>
        {{ $footer_extend ?? '' }}

        @if(count($errors) > 0)
            <script>$('#alert-center-modal').modal('show');</script>
        @endif
        @if(session('status') != null)
            <script>$('#success-center-modal').modal('show');</script>
        @endif
    </body>
</html>


