<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>TaskFlow - Liox Foundation</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://site-assets.fontawesome.com/releases/v6.5.2/css/all.css">
    <link rel="icon" href="{{ URL('images/cropped-android-chrome-512x512-1-32x32.png') }}" sizes="32x32" />
    <link rel="icon" href="{{ URL('images/cropped-android-chrome-512x512-1-192x192.png') }} " sizes="192x192" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/datepicker.min.js"></script>



    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body x-data="{ 'loaded': true, 'darkMode': true, 'stickyMenu': false, 'sidebarToggle': false, 'scrollTop': false }" x-init="darkMode = JSON.parse(localStorage.getItem('darkMode'));
$watch('darkMode', value => localStorage.setItem('darkMode', JSON.stringify(value)))" :class="{ 'dark text-bodydark bg-boxdark-2': darkMode === true }">
    @livewire('addons.toast')
    @auth
        <div class="flex h-screen overflow-hidden">
            @livewire('partials.sidebar')
            <div class="relative flex flex-col flex-1 overflow-x-hidden">
                @livewire('auth.partials.header')
                <div class="flex-1 overflow-y-auto">

                    {{ $slot }}
                    @if (!auth()->user()->setup_completed)
                        @livewire('addons.onboarding')
                    @endif
                </div>
            </div>
        </div>
    @else
        {{ $slot }}
    @endauth


</body>




</html>
