<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Clientes</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 3px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h3>Clientes</h3>
    <table>
        <thead>
            <tr>
                <th>Cliente</th><th>Documento</th><th>Telefono</th><th>Email</th><th>Direccion</th><th>Autor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $c)
            <tr>
                <td>{{ $c->nombre }}</td>
                <td>{{ $c->tipo_documento }} - {{ $c->num_documento }}</td>
                <td>{{ $c->telefono }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->direccion }}</td>
                <td>{{ $c->user }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
