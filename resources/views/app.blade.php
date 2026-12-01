<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="LancerSky: a private workspace for freelancers to find, save and track local clients.">
        <link rel="icon" type="image/svg+xml" href="/favicon.svg">

        <title>{{ config('app.name', 'LancerSky') }}</title>

        <script>
            // Apply the saved theme before first paint to avoid a flash.
            try {
                if (localStorage.getItem('lancersky:theme') === 'light') {
                    document.documentElement.classList.remove('dark');
                }
            } catch {
                /* storage unavailable: keep the dark default */
            }
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div id="app"></div>
    </body>
</html>
