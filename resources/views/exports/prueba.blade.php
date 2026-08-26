<!DOCTYPE html>
<html>
<head>
    <title>Prueba Export</title>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Matrícula</th>
                <th>Pregunta</th>
                <th>Respuesta</th>
                <th>Pregunta Adicional</th>
                <th>Respuesta Adicional</th>
                <th>Evaluación</th>
                <th>Interpretación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row['Nombre'] }}</td>
                <td>{{ $row['Matrícula'] }}</td>
                <td>{{ $row['Pregunta'] }}</td>
                <td>{{ $row['Respuesta'] }}</td>
                <td>{{ $row['Pregunta Adicional'] }}</td>
                <td>{{ $row['Respuesta Adicional'] }}</td>
                <td>{{ $row['Evaluación'] }}</td>
                <td>{{ $row['Interpretación'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
