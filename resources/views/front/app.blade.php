<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="Digi Recrute - Espace collaborateur, recrute">
    <meta name="author" content="Digiup">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">

    <title>Digi Recrute :: E-recrut</title>
     @yield('css')
    <!-- vendor css -->
    <link href="{{ asset('lib/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/dashforge.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.css">
</head>
<body class="app">
  <div id="page-container">
      <div id="content-wrap">
        <header>
                @include('front.include.header')
        </header>


        @yield('content')


      </div>  
      <footer class="page-footer font-small unique-color-dark" id="footer">
          @include('front.include.footer')
      </footer>

      @yield('deps')
  </div>
</body>
</html>