<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? '' }}</title>

    {{-- i put this line to include vite assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- i put this line to include livewire styles and scripts --}}
    @livewireStyles

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">


    {{-- Swiper CSS ==> if blade have swiper it will run this --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />


</head>

<body class="bg-slate-200 dark:bg-slate-700 text-right font-sans">
    @livewire('partials.navbar')
    <main>
        {{ $slot }}
    </main>
    {{-- iput this line to include livewire styles and scripts --}}
    @livewire('partials.footer')
    @livewireScripts


    {{-- Swiper JS ==> if blade have swiper it will run this --}}
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    {{-- sweet alert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>

</html>