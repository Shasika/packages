<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>ClientHub</title>

    {{-- Preconnect to improve connection speed --}}
    <link rel="preconnect" href="{{ url('/') }}">
    <link rel="dns-prefetch" href="{{ url('/') }}">

    {{-- Preload critical fonts if any --}}
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"></noscript>

    @vite(['resources/css/client.css', 'resources/js/client/app.js'])

    {{-- Inline critical CSS for faster first paint --}}
    <style>
        body { font-family: 'Inter', system-ui, -apple-system, sans-serif; }
        #client-app { min-height: 100vh; }
        .loading-spinner { display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .loading-spinner::after { content: ''; width: 40px; height: 40px; border: 3px solid #e5e7eb; border-top-color: #6366f1; border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body class="bg-gray-50 antialiased">
    <div id="client-app">
        {{-- Show loading spinner while Vue loads --}}
        <div class="loading-spinner"></div>
    </div>
</body>
</html>
