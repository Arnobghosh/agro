@php 
    $all_company    = App\Models\Company::where('status', 1)->orderBy('company_name', 'asc')->get();
@endphp

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Web Ecommerce</title>
  <meta name="description" content="Ecommerce">
  <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1.0">

  <link rel="shortcut icon" type="image/x-icon" href="assets/">
  <!-- Place favicon.ico in the root directory -->

  <!-- CSS here -->
  <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/fontawsome/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/fontawsome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/animate.min.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/slick.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/select2.min.css') }}">
  <!-- <link rel="stylesheet" href="assets/css/odometer.css"> -->
  <link rel="stylesheet" href="{{ asset('frontend/css/magnific-popup.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">

</head>

<body>

  @yield('content')

  <!-- JS here -->
  <script src="{{ asset('frontend/js/vendor/jquery-3.6.0.min.js') }}"></script>
  <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('frontend/js/wow.min.js') }}"></script>
  <script src="{{ asset('frontend/js/slick.min.js') }}"></script>
  <script src="{{ asset('frontend/js/select2.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('frontend/js/countdown.min.js') }}"></script>
  <script src="{{ asset('frontend/js/jquery.odometer.min.js') }}"></script>
  <script src="{{ asset('frontend/js/script.js') }}"></script>

  @yield('js')
</body>

</html>