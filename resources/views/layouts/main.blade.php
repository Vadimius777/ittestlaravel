<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <title>@yield('header-title')</title>
</head>
<body>
<header>
    <nav class="navigate">
        <a href="{{route('home')}}">Домашняя</a>
        <a href="/about">О нас</a>
        <a href="/contact">Контакты</a>
        <a href="/posts">Посты</a>
    </nav>
</header>
@yield('content')
</body>
</html>



