<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>SOLICITUD DE VACACIONES</h1>
    <p>El empleado {{ $data['name'] }} con el correo {{$data['email']}} ha solicitado la siguiente fecha de vacaciones</p>
    <p><strong>{{$data['day']}}</strong></p>
</body>
</html>
