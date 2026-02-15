<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>array страница</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
<header class="flex justify-between items-center p-2 bg-gray-100">
    <div class="w-26">
        <img src="{{ Vite::asset('resources/images/png1.webp') }}" alt="logo">
    </div>
    <nav class="mr-10">
        <a href="/home">Главная</a>
    </nav>
</header>

<h1 class="text-2xl m-4">Список товаров</h1>
<div class="ml-6 space-x-8">
    <a href="/array/sort">Сортировать массив</a>
    <a href="/array/shuffle">Перемешать массив</a>
    <a href="/array/filter">Отфильтровать массив</a>
</div>

<div class="grid grid-cols-3 gap-6 p-6">

    @foreach($products as $product)
        <div class="border border-green-400 p-4 rounded shadow">
            <img class="mb-3"
                    src="{{ Vite::asset('resources/images/' . $product['path']) }}"
                    alt="{{ $product['title'] }}"
            >
            <h3 class="text-lg font-bold">{{ $product['title'] }}</h3>
            <p>{{ $product['price'] }} &#8381;</p>
        </div>
    @endforeach

</div>

<footer>
    <p>&copy; Давтян О.А., 2026</p>
</footer>
</body>

</html>