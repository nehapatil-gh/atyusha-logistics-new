<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0c1d33">
    <meta name="description" content="@yield('meta_description', 'Road freight, transport and distribution by Atyusha Logistics LLP.')">
    <title>@yield('title', 'Atyusha Logistics LLP | Road Freight &amp; Transport')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="16x16 32x32 48x48 64x64">
    <link rel="icon" type="image/png" href="{{ asset('images/icons/favicon-32x32.png') }}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{ asset('images/icons/icon-192.png') }}" sizes="192x192">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|space-grotesk:500,600,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @vite(['public_html/resources/css/app.css', 'public_html/resources/css/redesign.css', 'public_html/resources/js/app.js'])
    @stack('head')
    @stack('structured_data')
</head>
<body>
    <a class="visually-hidden-focusable" href="#main-content">Skip to content</a>
    <x-site-header />

    <main id="main-content">
        @yield('content')
    </main>

    <x-site-footer />

    <x-whatsapp-link />
</body>
</html>
