@props(['title' => 'Home'])
<script src ="{{ asset('js/courses.js') }}" defer></script>
<script src="{{ asset('js/students.js') }}" defer></script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Training Institue</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-100 text-gray-900">
    <x-navbar />

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
