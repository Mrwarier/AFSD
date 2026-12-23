<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Training Institute' }} | TIMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-slate-100 text-slate-900 antialiased">

    <x-navbar />

    <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 md:px-6 md:py-10 lg:px-8">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />

    <script src="{{ asset('js/tims-list.js') }}"></script>
    @stack('scripts')

</body>
</html>
