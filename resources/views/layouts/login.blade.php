<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <title>{{ config('app.name', 'Laravel') }}</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Vendor styles -->
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/zwicon/zwicon.min.css')}}">
        <link rel="stylesheet" href="{{asset('admin/resources/vendors/animate.css/animate.min.css')}}">

        <!-- App styles -->
        <link rel="stylesheet" href="{{asset('admin/resources/css/app.min.css')}}">
    </head>

    <body data-sa-theme="1">
        {{ $slot }}
        <x-ie-alert />

        <!-- Javascript -->
        <!-- Vendors -->
        <script src="{{asset('admin/resources/vendors/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/popper.js/popper.min.js')}}"></script>
        <script src="{{asset('admin/resources/vendors/bootstrap/js/bootstrap.min.js')}}"></script>

        <!-- App functions and actions -->
        <script src="{{asset('admin/resources/js/app.min.js')}}"></script>
    </body>
</html>
