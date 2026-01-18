<!DOCTYPE html>
<html @yield('html_attribute')>

<head>
    @include('layouts.partials/title-meta')

    @include('layouts.partials/head-css')
    @stack('styles')
</head>

<body>

    <!-- Begin page -->
    <div class="wrapper">

        @include('layouts.partials/menu')

        <!-- ============================================================== -->
        <!-- Start Main Content -->
        <!-- ============================================================== -->

        <div class="content-page">

            <div class="container-fluid">

                @yield('content')

            </div>

            @include('layouts.partials/footer')

        </div>

        @include('layouts.partials/customizer')


    </div>


    @include('nchat.nchat-global')


    <div class="global-preloader"><div class="loader"></div></div>
    <script>
        window.authUserId = @json(auth()->id());
        window.chatJsonListUrl = '{{route('nchat.json.chat.list')}}';
    </script>

    @include('layouts.partials/footer-scripts')
    @vite('public/js/pages/nchat.js')
</body>
</html>
