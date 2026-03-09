<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    {{-- bootstrap css --}}
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">

    {{-- css thuần nếu có --}}
    <link rel="stylesheet" href="{{ asset('admin/style.css') }}">
</head>
<body>

    {{-- SIDEBAR --}}
    
    {{-- HEADER --}}
    
    {{-- CONTENT --}}
    @yield('content')

    {{-- bootstrap js --}}
    <script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>