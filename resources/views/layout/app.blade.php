<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>SchoolERP — School Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    @include('includes.sidebar')

    <!-- MAIN -->
    <main class="main" id="main">

        <!-- HEADER -->
        @include('includes.header')

        <!-- PAGE CONTENT -->
        @yield('content')

    </main>

</div>

<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>