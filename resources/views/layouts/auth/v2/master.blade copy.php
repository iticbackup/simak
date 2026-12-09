<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('new_assets') }}/assets/css/app.css">
    <link rel="stylesheet" href="{{ asset('new_assets') }}/assets/css/tailwind.css">
    <script>
        try {
            if (localStorage.getItem('sf_theme') === "dark") {
                document.documentElement.classList.add("dark")
            } else {
                document.documentElement.classList.remove("dark")
            }
        } catch (e) {}
    </script>
</head>
<body class="auth-body">
    @yield('content')
    <script src="{{ asset('new_assets') }}/assets/js/app.js"></script>
    <script>
        // No layout injection needed for auth pages
        (function () {
            if (localStorage.getItem("sf_theme") === "dark") {
                document.documentElement.classList.add("dark");
            }
        })();

        // Initialize Toast
        document.addEventListener("DOMContentLoaded", () => Toast.init());
    </script>
    @yield('js')
</body>
</html>
