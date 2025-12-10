<!DOCTYPE html>
<html lang="en" @yield('html_attribute')>

<head>

    <meta charset="utf-8">
    <title>{{ $title }} | Norban Group Limited</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Norban Group Limited Admin Dashboard Template">
    <meta name="keywords" content="Norban Group Limited, Marketing Summary, Yarn Import Export Management, ERP Integration,Knitwear Manufacturing">
    <meta name="author" content="Norban Group Limited">

    <!-- App favicon -->
    <link rel="shortcut icon" href="/images/favicon.ico">        

    @include('layouts.partials/head-css')

</head>

<body @yield('body_attribute')>

    @yield('content')

    @include('layouts.partials/footer-scripts')

</body>

</html>