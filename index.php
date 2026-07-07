
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Hospital Salud Integral - Panel</title>
    <style>
        :root {
            --primary-color: #1e3a8a; /* Azul Marino Hospitalario */
            --secondary-color: #0d9488; /* Verde Clínico / Menta */
            --bg-color: #f8fafc; /* Gris muy claro, limpio */
            --text-color: #334155;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        h2 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 30px;
            font-weight: 600;
        }

        /* Formulario Elegante */
        form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border-top: 5px solid var(--primary-color);
            margin-bottom: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        form h3 {
            grid-column: span 2;
            margin: 0 0 10px 0;
            color: var(--primary-color);
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        input {
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus {
            border-color: var(--primary-color);
        }

        button.btn-submit {
            grid-column: span 2;
            background: var(--primary-color);
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
        }

        button.btn-submit:hover {
            background: #172554;
        }

        /* Tabla de Mostrar Pacientes */
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        th {
            background-color: #f1f5f9;
            color: var(--primary-color);
            padding: 12px;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background-color: #f8fafc;
        }

        /* Botones de Acción */
        .btn {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
        }

        .btn-edit {
            background-color: #f59e0b;
            color: white;
            margin-right: 5px;
        }

        .btn-delete {
            background-color: #ef4444;
            color: white;
        }

        .btn-edit:hover { background-color: #d97706; }
        .btn-delete:hover { background-color: #dc2626; }
    </style>
</head>
<body>

<div class="container">
    <h2>Hospital Salud Integral</h2>

    <form action="Guardar.php" method="POST">
        <h3>Registro de Pacientes</h3>
        <div class="form-group">
            <input type="text" name="nombre" placeholder="Nombre" required>
        </div>
        <div class="form-group">
            <input type="text" name="apellido" placeholder="Apellido" required>
        </div>
        <div class="form-group">
            <input type="number" name="edad" placeholder="Edad" required>
        </div>
        <div class="form-group">
            <input type="text" name="sexo" placeholder="Sexo">
        </div>
        <div class="form-group">
            <input type="text" name="telefono" placeholder="Teléfono">
        </div>
        <div class="form-group">
            <input type="text" name="direccion" placeholder="Dirección">
        </div>
        <div class="form-group full-width">
            <input type="text" name="diagnostico" placeholder="Diagnóstico">
        </div>
        <div class="form-group full-width">
            <input type="date" name="fecha_ingreso" required>
        </div>
        <button type="submit" class="btn-submit">Guardar Registro</button>
    </form>

   <div class="table-container">
    <h3>Pacientes Internados</h3>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Edad</th>
                <th>Sexo</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>Diagnóstico</th>
                <th>Fecha Ingreso</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php include("mostrar.php"); ?>
        </tbody>
    </table>
</div>
</div>

</body>
</html>