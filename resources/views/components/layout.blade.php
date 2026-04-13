<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard | Boron - Responsive Neubrutalism Bootstrap 5 Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />

    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <link href="/bundles/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="/bundles/bootstrap.rtl.min.css" rel="stylesheet" type="text/css" />

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
<!-- Begin page -->
<div class="wrapper">

    {{ $slot }}

</div>
<!-- END wrapper -->



<!-- Vendor js -->
<script src="/bundles/bootstrap.bundle.min.js"></script>

<!-- App js -->
{{--<script src="/bundles/app.js"></script>--}}

<script src="/bundles/form.js"></script>

</body>

</html>
