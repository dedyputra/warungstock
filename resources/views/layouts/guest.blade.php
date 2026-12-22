<!DOCTYPE html>
<html lang="id">

<head>
    @include('layouts.partials.head')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @stack('styles')
</head>

<body>
    @yield('content')

    @include('layouts.partials.scripts')
    @stack('scripts')
</body>

</html>
