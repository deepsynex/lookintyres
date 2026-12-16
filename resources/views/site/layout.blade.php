<!DOCTYPE html>
<html lang="en" class="[--font-family:Outfit] scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Look In Tyres — Multi-brand tyre wholesaler in the MEA')</title>
    <meta name="description" content="@yield('description', 'Look in Tyres is a UAE tyre trading company and a leading multi-brand tyre wholesaler in the MEA, offering a wide range of premium and budget tyres.')">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=League+Spartan:wght@500;600;700;800&family=Outfit:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/landing.js'])
</head>
<body class="bg-white font-sans text-body antialiased">
@include('site.partials.header')

<main>
@yield('content')
</main>

@include('site.partials.footer')

</body>
</html>
