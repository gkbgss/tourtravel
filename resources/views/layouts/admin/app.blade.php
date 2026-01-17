<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bultrix :: Administrative Panel</title>

    <link rel="icon" href="{{ url('images/header/logo (5).png') }}" type="image/png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="{{url('asset/plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{url('asset/css/adminlte.min.css')}}">
    <link rel="stylesheet" href="{{url('asset/plugins/dropzone/min/dropzone.min.css')}}">
    <link rel="stylesheet" href="{{url('asset/plugins/dropzone/dropzone.css')}}">
    <link rel="stylesheet" href="{{url('asset/css/custom.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/jquery.datetimepicker.min.css">
    
    <!-- SELECT2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    @include('layouts.admin.header')
    @include('layouts.admin.sidebar')

    <div class="content-wrapper bg-white">
        @yield('content')
    </div>

    @include('layouts.admin.footer')
</div>

<!-- ================= SCRIPTS ================= -->

<script src="{{url('asset/plugins/jquery/jquery.min.js')}}"></script>
<script src="{{url('asset/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{url('asset/js/adminlte.min.js')}}"></script>
<script src="{{url('asset/js/demo.js')}}"></script>

<script src="{{url('asset/plugins/dropzone/min/dropzone.min.js')}}"></script>
<script src="{{url('asset/plugins/dropzone/dropzone.js')}}"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.4/jquery.datetimepicker.full.min.js"></script>

<!-- SELECT2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<!-- CKEDITOR -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>


<!-- SAFE INIT SCRIPTS -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ✅ CKEDITOR (THIS IS THE IMPORTANT PART)
    if (typeof CKEDITOR !== 'undefined') {
        document.querySelectorAll('.editor').forEach(function (el) {
            if (el.id && !CKEDITOR.instances[el.id]) {
                CKEDITOR.replace(el.id, { height: 250 });
            }
        });
    }

    // ✅ DATETIME PICKER (SAFE)
    if ($('#shipped_date').length) {
        $('#shipped_date').datetimepicker({
            format: 'Y-m-d H:i:s'
        });
    }

    // ✅ SELECT ALL (SAFE)
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.color-checkbox').forEach(cb => {
                cb.checked = selectAll.checked;
            });
        });
    }

});
</script>

@stack('scripts')

</body>
</html>
