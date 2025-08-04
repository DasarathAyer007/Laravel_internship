<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    {{-- <link rel="icon" href="{{ mix('favicon.ico') }}" type="image/x-icon"> --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">


    <title>@yield('title')</title>
</head>
<body>
 @if (! View::hasSection('navbar'))
    @include("navbar")
@endif
    
    @yield('content')

</body>
</html>

