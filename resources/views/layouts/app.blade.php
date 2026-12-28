<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>@yield('title') - Rental Mobil</title>
    @include('layouts.meta')
    @include('layouts.styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        @include('layouts.navbar')
        @include('layouts.sidebar')
        @include('layouts.content')
        @include('layouts.footer')
    </div>
    @include('layouts.scripts')
</body>

</html>
