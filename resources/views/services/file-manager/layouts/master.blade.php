<!doctype html>
<html lang="en">
<head>
    @include('layouts.files.init.head')
    <style>
        .logo a {
            position: relative;
            display: inline-block;
        }

        /* hide active logo by default */
        .logo a .logo-active {
            display: none;
        }

        /* show active logo when link is active */
        .logo a.active .logo-default {
            display: none;
        }
        .logo a.active .logo-active {
            display: block;
        }

        /* optional: remove border/background from logo */
        .logo a.active {
            border: none;
            background: none;
            padding: 0;
        }


    </style>
</head>
<body>
<!-- Preloader -->
@include('layouts.files.includes.parsers.pre-loader')
<!-- ./ Preloader -->

<!-- Layout wrapper -->
<div class="layout-wrapper">
    <!-- Header -->
    @include('layouts.files.includes.overalls.header')
    <!-- ./ Header -->

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <!-- begin::navigation -->
        @include('layouts.files.includes.overalls.navigation')
        <!-- end::navigation -->

        <!-- Content body -->
        <div class="content-body">
            @yield('wrapper')

            <!-- Footer -->
            @include('layouts.files.includes.overalls.footer')
            <!-- ./ Footer -->
        </div>
        <!-- ./ Content body -->

        <!-- Sidebar group -->
        @include('layouts.files.includes.overalls.sidebar')
        <!-- ./ Sidebar group -->
    </div>
    <!-- ./ Content wrapper -->
</div>
<!-- ./ Layout wrapper -->

@include('layouts.files.init.scripts')
</body>
</html>
