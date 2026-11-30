<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title></title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="{{ asset('dist/css/bootstrap.min.css') }}">
    </head>
    <body>

    <header>
        <h1>ACTIVATE</h1>
         @include('partials.nav')
    </header>

    <!-- 
    @props([
        'title'
    ])
    -->

    <main>
        {{$slot}}
    </main>


    <script src="{{ asset('dist/js/bootstrap.bundle.min.js') }}"></script>
    </body>
</html>


