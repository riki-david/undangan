{{-- components/layouts/base.blade.php --}}
@props(['title' => config('app.name')])
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    {{ $head ?? '' }}
    @stack('head')
</head>

<body {{ $attributes }}>
    {{ $slot }}
    {{ $scripts ?? '' }}
    @stack('scripts')
</body>

</html>
