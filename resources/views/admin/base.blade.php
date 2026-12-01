<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin — ARVIFOR')</title>
    @include('site.partials.favicon')
    @vite(['resources/css/admin/custom_template.css', 'resources/js/admin/custom_template.js'])
</head>
<body>
    @yield('content')
</body>
</html>
