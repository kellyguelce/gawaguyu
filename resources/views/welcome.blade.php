<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    {{-- Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f5f5dc] font-instrument-sans flex flex-col">

    <nav class="pt-16 flex items-center justify-center space-x-24">
        
        <ul class="flex items-center space-x-24">
            <li>
                <a href="/" class="underline">Home</a>
            </li>
            <li>
                <a href="/" class="underline">About Us</a>
            </li>
        </ul>

        <div>
            <img src="{{ asset('storage/img/logo.png') }}"
                alt=""
                class="w-24"
            >
        </div>

        <ul class="flex items-center space-x-24">
            <li>
                <a href="/" class="underline">Products</a>
            </li>
            <li>
                <a href="/" class="underline">Contact Us</a>
            </li>
        </ul>
    </nav>

    <header class="container mx-auto h-[525px]">
        <div class="w-full h-full relative">
            <img src="{{ asset('storage/img/hero.PNG') }}"
                alt=""
                class="absolute -top-28 bottom-0 left-0 right-0 object-center object-cover"
            >

            {{-- The button --}}
            <img src="{{ asset('storage/img/hero-button.png') }}"
                alt=""
                class="absolute w-80 -bottom-32 left-1/2 -translate-x-[30%]"
            >
        </div>
    </header>

    <section class="container mx-auto mt-32 flex flex-col space-y-4">
        <h1 class="font-weird text-9xl uppercase">Gawa guyu</h1>
        <p class="text-5xl">
            We put joy in your cup.
        </p>
    </section>

</body>
</html>
