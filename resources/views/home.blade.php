<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>home страница</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
<header class="flex justify-between items-center p-4 bg-gray-100">
    <div class="w-26">
        <img src="{{ Vite::asset('resources/images/png1.webp') }}" alt="logo">
    </div>
    <nav class="space-x-7">
        <a href="/">Главная</a>
        <a href="/array">Массивы</a>
    </nav>
</header>

<main class="container mx-auto p-6">

    <h1 class="text-2xl">home page</h1>

    <div class="flex items-center gap-7">
        <div class="w-1/2">
            <p>
                Lorem ipsum dolor sit amet consectetur adipisicing elit.
                Deserunt iure consequuntur culpa aliquid voluptates!
                Distinctio nisi quia eos, unde, veritatis doloremque ipsa
                architecto earum accusantium alias et voluptate fugit placeat?
            </p>
        </div>

        <div class="w-1/2">
            <img class="rounded shadow"
                    src="{{ Vite::asset('resources/images/png2.png') }}"
                    alt="image"
            >
        </div>
    </div>

</main>

<footer class="text-center p-4 bg-gray-100 mt-8">
    <p>&copy; Давтян О.А., 2026</p>
</footer>
</body>

</html>