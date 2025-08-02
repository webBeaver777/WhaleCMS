{{--

=========================================================
* Argon Dashboard PRO - v1.0.0
=========================================================

* Product Page: https://www.creative-tim.com/product/argon-dashboard-pro-laravel
* Copyright 2018 Creative Tim (https://www.creative-tim.com) & UPDIVISION (https://www.updivision.com)

* Coded by www.creative-tim.com & www.updivision.com

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

--}}
    <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('black') }}/img/apple-icon.png">
    <link rel="icon" type="image/png" href="{{ asset('black') }}/img/favicon.ico">
    <script href="/tinymce/js/tinymce/tinymce.min.js"></script>
{{--    <script src="https://cdn.tiny.cloud/1/k9qc23c395wpq51x8gpap7k1l6hyq8dp7zp22rdzmy404e9y/tinymce/6/tinymce.min.js"--}}
{{--            referrerpolicy="origin"></script>--}}
    <title>
        {{ config('app.name', 'Meta Force Admin Area') }}
    </title>
    <!--     Fonts and icons     -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap"
          rel="stylesheet">
    <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <!-- Nucleo Icons -->
    <link href="{{ asset('black') }}/css/nucleo-icons.css" rel="stylesheet"/>
    <!-- CSS Files -->
    <link href="{{ asset('css') }}/black-dashboard.css?v=2.0.0" rel="stylesheet"/>
    <link href="{{ asset('css') }}/styles.css?v=2.0.0" rel="stylesheet"/>
    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link href="{{ asset('black') }}/demo/demo.css" rel="stylesheet"/>

    <!-- Bootstrap Tourost -->
    <link href="{{ asset('black') }}/demo/bootstrap-tourist.css" rel="stylesheet"/>
    <link href="{{ asset('css') }}/black-dashboard.css" rel="stylesheet"/>

    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/38.0.0/classic/ckeditor.js"></script>
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/43.0.0/ckeditor5.css">
    @stack('css')

</head>
<body class="{{ $class ?? '' }}">
<style>
    #ofBar {
        display: none;
    }
     .ck-editor__editable_inline {
         background: transparent !important;
     }

    .ck-editor__top {
        background: transparent !important;
    }

</style>
@if (auth()->check() && !in_array(request()->route()->getName(), ['welcome', 'page.pricing', 'page.lock', 'page.error']))
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    @include('layouts.page_templates.auth')

    {{--    @include('alerts.feedback')--}}
@else
    @include('layouts.page_templates.guest')
@endif

<!--   Core JS Files   -->
<script src="{{ asset('black') }}/js/core/jquery.min.js"></script>
<!-- Подключение библиотеки jQuery UI -->

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="{{ asset('black') }}/js/core/popper.min.js"></script>
<script src="{{ asset('black') }}/js/core/bootstrap.min.js"></script>
<script src="{{ asset('black') }}/js/plugins/perfect-scrollbar.jquery.min.js"></script>
<script src="{{ asset('black') }}/js/plugins/moment.min.js"></script>
<!--  Plugin for Switches, full documentation here: http://www.jque.re/plugins/version3/bootstrap.switch/ -->
<script src="{{ asset('black') }}/js/plugins/bootstrap-switch.js"></script>
<!--  Plugin for Sweet Alert -->
<script src="{{ asset('black') }}/js/plugins/sweetalert2.min.js"></script>
<!--  Plugin for Sorting Tables -->
<script src="{{ asset('black') }}/js/plugins/jquery.tablesorter.js"></script>
<!-- Forms Validations Plugin -->
<script src="{{ asset('black') }}/js/plugins/jquery.validate.min.js"></script>
<!--  Plugin for the Wizard, full documentation here: https://github.com/VinceG/twitter-bootstrap-wizard -->
<script src="{{ asset('black') }}/js/plugins/jquery.bootstrap-wizard.js"></script>
<!--	Plugin for Select, full documentation here: http://silviomoreto.github.io/bootstrap-select -->
<script src="{{ asset('black') }}/js/plugins/bootstrap-selectpicker.js"></script>
<!--  Plugin for the DateTimePicker, full documentation here: https://eonasdan.github.io/bootstrap-datetimepicker/ -->
<script src="{{ asset('black') }}/js/plugins/bootstrap-datetimepicker.js"></script>
<!--  DataTables.net Plugin, full documentation here: https://datatables.net/    -->
<script src="{{ asset('black') }}/js/plugins/jquery.dataTables.min.js"></script>
<!--	Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
<script src="{{ asset('black') }}/js/plugins/bootstrap-tagsinput.js"></script>
<!-- Plugin for Fileupload, full documentation here: http://www.jasny.net/bootstrap/javascript/#fileinput -->
<script src="{{ asset('black') }}/js/plugins/jasny-bootstrap.min.js"></script>
<!--  Full Calendar Plugin, full documentation here: https://github.com/fullcalendar/fullcalendar    -->
<script src="{{ asset('black') }}/js/plugins/fullcalendar.min.js"></script>
<!-- Vector Map plugin, full documentation here: http://jvectormap.com/documentation/ -->
<script src="{{ asset('black') }}/js/plugins/jquery-jvectormap.js"></script>
<!--  Plugin for the Sliders, full documentation here: http://refreshless.com/nouislider/ -->
<script src="{{ asset('black') }}/js/plugins/nouislider.min.js"></script>
<!-- Boostrap tour -->
<script src="{{ asset('black') }}/demo/bootstrap-tourist.js"></script>
<!--  Google Maps Plugin    -->
<!-- Place this tag in your head or just before your close body tag. -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCbVUXb1ZCXDbVu5V-0AjxpikPl6jmgpbQ"></script>
<!-- Chart JS -->
<script src="{{ asset('black') }}/js/plugins/chartjs.min.js"></script>
<!--  Notifications Plugin    -->
<script src="{{ asset('black') }}/js/plugins/bootstrap-notify.js"></script>
<!-- Control Center for Black Dashboard: parallax effects, scripts for the example pages etc -->
<script src="{{ asset('black') }}/js/black-dashboard.min.js?v=1.0.1"></script>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<!-- Black Dashboard DEMO methods, don't include it in your project! -->
<script src="{{ asset('black') }}/demo/demo.js"></script>
<script src="{{ asset('black') }}/js/settings.js"></script>
<script src="{{ asset('black') }}/demo/jquery.sharrre.js"></script>
<script>
    const DO_HOST = "<?= env('DO_SPACES_URL'); ?>";
</script>
<script type="text/javascript" src="{{ asset('js') }}/posts.js"></script>
<script type="text/javascript" src="{{ asset('js') }}/jquery.colorbox-min.js"></script>
<script type="text/javascript" src="/packages/barryvdh/elfinder/js/standalonepopup.js"></script>
@stack('js')
@include('alerts.errors')

</body>

</html>
