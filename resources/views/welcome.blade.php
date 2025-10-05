<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dobrodošli | Univerzitet u Kragujevcu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-100 font-sans">
    <div class="min-h-screen flex flex-col justify-center items-center">
    <img src="{{ asset('images/unikg.png') }}" alt="Grb Univerziteta" class="w-32 h-auto mb-4">
    <img src="{{ asset('images/ePrijava.png') }}" alt="ePrijava logo" class="w-auto h-24 mb-4">
    <h1 class="text-4xl font-bold text-gray-800 mb-4">
        Dobrodošli na portal za prijavu kandidata.
    </h1>
    <p class="text-gray-600 mb-8 text-center max-w-xl">
        Putem ovog portala možete izvršiti prijavu na konkurs za upis na fakultete
        Univerziteta u Kragujevcu.<br> Prijavite se ili kreirajte nalog da započnete proces.
    </p>

    <div class="flex space-x-4">
        @if (Route::has('login'))
            <a href="{{ route('login') }}"
               class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Prijava
            </a>
        @endif

        @if (Route::has('register'))
            <a href="{{ route('register') }}"
               class="px-6 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                Registracija
            </a>
        @endif
    </div>

    <div class="mt-8">
        <a href="{{ route('guest.info') }}"
        class="px-6 py-2 text-[#545e79] hover:text-red-600 rounded-lg transition">
        Informiši se o aktivnim konkursima
        </a>
    </div>

</div>
<footer class="bg-white shadow text-center py-4">
    ePrijava &copy; | Copyright 2025
</footer>
</body>
</html>
