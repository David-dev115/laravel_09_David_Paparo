<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body>

    <x-navbar></x-navbar>

    <section class="container-fluid py-5 bg-primary-subtle min-vh-100">
        <div class="container">
            <div class="row">
                {{ $slot }}
            </div>
        </div>
    </section>

</body>
</html>
