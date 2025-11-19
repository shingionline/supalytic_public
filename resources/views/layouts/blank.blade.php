<!doctype html>
<html lang="en">
<head>
@include('layouts.head')
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
@yield('title_description')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="{{ mix('js/app.js') }}" defer></script>
<link href="{{ mix('css/app.css') }}" rel="stylesheet">
<link rel="icon" href="/favicon.ico" type="image/x-icon"/>

</head>
<body class="d-flex flex-column min-vh-100">
@include('layouts.body')
<script>0</script>

<div id="app">
<div id="container">
  @yield('content')
</div>
</div>

</body>
</html>
