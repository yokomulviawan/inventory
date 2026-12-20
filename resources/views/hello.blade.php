<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Halo, {{ $nama }}!</h1>
    <p>Aplikasi {{ config('app.name') }} sudah berjalan.</p>
    <p>Waktu server: {{ now()->format('d-m-Y H:i') }}</p>
</body>

</html>