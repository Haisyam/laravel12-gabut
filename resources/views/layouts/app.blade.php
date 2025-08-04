<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Web Informasi') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="bg-glassblue/10 min-h-screen">
    <div class="container mx-auto py-6">
        @yield('content')
    </div>
</body>
</html>
