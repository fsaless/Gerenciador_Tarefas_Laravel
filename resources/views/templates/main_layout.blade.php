<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('/assets/calendar.svg') }}" type="image/x-icon">
    @if (!empty($datatables))
        <link rel="stylesheet" href="{{ asset('assets/datatables/datatables.min.css') }}">
        <script src="{{ asset('assets/datatables/jquery/jquery.min.js') }}"></script>
        <link rel="stylesheet" href="{{ asset('assets/styles2.css') }}">
    @endif

</head>

<body class="d-flex flex-column min-vh-100">

    @include('nav')

    @yield('content')

    @include('footer')

    <script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>
    @if (!empty($datatables))
        <script src="{{ asset('assets/datatables/datatables.min.js') }}"></script>
    @endif
</body>

</html>
