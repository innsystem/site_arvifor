<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Painel — ARVIFOR')</title>
    @include('site.partials.favicon')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=barlow:400,500,600,700|barlow-condensed:600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/admin/custom_template.css', 'resources/js/admin/custom_template.js'])
</head>
<body class="@yield('body-class', 'admin-body')">
    @include('admin.partials.flash')
    @yield('content')
</body>
</html>
