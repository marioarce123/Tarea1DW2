<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Lista de Cursos</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #e9eef5;
            margin: 0;
            padding: 40px;
        }
        
        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 32px;
        }
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        thead {
            background: #4c8bf5;
            color: white;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            font-size: 16px;
        }

        tbody tr:nth-child(even) {
            background: #f2f6ff;
        }

        tbody tr:hover {
            background: #dce7ff;
            transition: 0.3s;
        }

        th {
            font-weight: bold;
            letter-spacing: 0.5px;
        }
    </style>
</head>

<body>

    <h1>Lista de Cursos</h1>

    <table>
        <thead>
            <tr>
                <th>Curso</th>
                <th>Duración</th>
                <th>Aula</th>
                <th>Docente</th>
                <th>Horario</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($cursos as $curso)
                <tr>
                    <td>{{ $curso['nombre'] }}</td>
                    <td>{{ $curso['duracion'] }}</td>
                    <td>{{ $curso['aula'] }}</td>
                    <td>{{ $curso['docente'] }}</td>
                    <td>{{ $curso['horario'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>