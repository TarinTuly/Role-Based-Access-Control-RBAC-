<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Free minimal portfolio web site template,minmal portfolio,porfolio,bootstrap template,html template,photography " />

    <!-- site title -->
    <title>{{ config('app.name') }} | @yield('title', $page_title ?? '')</title>

    <link rel="icon" href="{{ asset(getSetting('favicon', 'assets/images/favicon.png')) }}" type="image/x-icon">


    <!-- google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">


    <!-- build:css -->
    <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
    <!-- endbuild -->

    <!-- custom css option -->
    <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/rtl.css')}}">
</head>

<body>
    <!-- ========== section start ========== -->
    <main role="main">
        @yield('content')
    </main>
    <!-- ========== section end ========== -->



    <!-- Template js -->
    <script type="script" src="{{asset('assets/js/auth.js')}}"></script>
    <!-- =========<< Js Script start here >>=========== -->
    <script>
        function myFunction() {
            var x = document.getElementById("myInput");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>

    @yield('js')
</body>

</html>