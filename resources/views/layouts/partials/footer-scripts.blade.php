<!-- jQuery (CDN) - ensure $ is available for plugins and inline scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

<!-- Page-level JS stack (for plugins like Select2, SweetAlert2) -->

<!-- App js (Vite bundle) -->
@vite('resources/js/app.js')

@stack('js')
<!-- Page-level scripts -->
@yield('script')
@yield('scripts')
@yield('script-bottom')
