<!-- Meta tags -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Tabler Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
    .ti {
        width: 1em;
        height: 1em;
        fill: currentColor;
    }
</style>


@vite('resources/js/config.js')

@vite('resources/scss/app.scss')
@vite('public/css/global.css')
@vite('public/css/nchat.css')
@stack('css')
@yield('css')
