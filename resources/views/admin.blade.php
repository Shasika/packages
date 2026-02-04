<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel</title>
    @vite(['resources/css/admin.css', 'resources/js/admin/app.js'])
</head>
<body class="bg-gray-100 antialiased">
    <div id="admin-app"></div>
</body>
</html>
