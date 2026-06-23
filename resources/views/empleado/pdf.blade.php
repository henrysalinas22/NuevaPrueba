<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8" />
    <title>Reporte de Autores</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #003366;
            --secondary: #40E0D0;
            --text: #222;
            --line: #e5e5e5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', Arial, sans-serif;
            font-size: 14px;
            color: var(--text);
            background: #fff;
            padding: 40px 40px 70px 40px;
            /* espacio extra para el pie */
            line-height: 1.45;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            border-bottom: 2px solid var(--line);
            padding-bottom: 20px;
        }

        .header img {
            height: 50px;
        }

        .header h1 {
            font-size: 22px;
            font-weight: 600;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        thead {
            background: var(--primary);
            color: #40E0D0;
        }

        th,
        td {
            padding: 12px 16px;
            text-align: left;
        }

        th {
            font-weight: 600;
        }

        tbody tr:nth-child(even) {
            background: var(--secondary);
        }

        tbody tr:hover {
            background: #40E0D0;
        }

        /* ---------- Pie de página ---------- */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50px;
            background: #fff;
            border-top: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            font-size: 11px;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="header">
        <!-- <img src="{{ public_path('assets/16507023.png') }}" alt="Logo"> -->
        <h1>
            <center>Reporte de Lista de Empleados</center>
        </h1>
    </div>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th scope="col">Nombre</th>
                <th scope="col">Apellido</th>
                <th scope="col">Salario Devengado</th>
                <th scope="col">ISSS</th>
                <th scope="col">AFP</th>
                <th scope="col">RENTA</th>
                <th scope="col">Salario Neto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($empleados as $empleados)
            <tr>
                <td>{{ $empleados->id }}</td>
                <td>{{ $empleados->nombre }}</td>
                <td>{{ $empleados->apellido }}</td>
                <td>{{ $empleados->salario_dev }}</td>
                <td>{{ $empleados->isss }}</td>
                <td>{{ $empleados->afp }}</td>
                <td>{{ $empleados->renta }}</td>
                <td>{{ $empleados->salario_neto }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pie de página visible para PDF -->
    <div class="footer">
        <span>Ingeniería de Software</span>
        <span>{{ \Carbon\Carbon::now()->format('d/m/Y') }}</span>
        <span>Página <span class="page"></span></span>
    </div>

    <!-- Script que DomPDF ejecuta internamente -->
    <script type="text/php">
        if (isset($pdf)) {
            $font = $fontMetrics->getFont("Inter", "normal");
            $pdf->page_text(540, 800, "Página {PAGE_NUM} de {PAGE_COUNT}", $font, 9, [0.33, 0.33, 0.33]);
        }
    </script>
</body>

</html>