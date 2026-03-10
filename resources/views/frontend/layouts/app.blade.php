<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NexaERP - Suite SIRH Moderne')</title>
    <meta name="description" content="@yield('description', 'NexaERP est une suite SIRH intégrée et modulaire pour simplifier, centraliser et optimiser la gestion de vos ressources humaines.')">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
    
    @stack('styles')
</head>
<body class="font-sans antialiased bg-white text-gray-900" x-data="{ mobileMenuOpen: false }">
    
    @include('frontend.partials.header')
    
    <main>
        @yield('content')
    </main>
    
    @include('frontend.partials.footer')
    
    @stack('scripts')
</body>
</html>
