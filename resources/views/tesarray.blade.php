<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tes Passing Data Array</h1> <br>

    {{ $var_nama }}

    <ul>
        @foreach($var_mobil as $m)
        <li>{{ $m }}</li>
        @endforeach
    </ul>
</body>
</html>