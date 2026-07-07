<?php
include("conexion.php");

if(isset($_GET['id_paciente'])) {
    $id_paciente = $_GET['id_paciente'];
    $query = "SELECT * FROM pacientes WHERE id_paciente= $id_paciente";
    $resultado = mysqli_query($conexion, $query);
    
    if(mysqli_num_rows($resultado) == 1) {
        $row = mysqli_fetch_array($resultado);
        $nombre = $row['nombre'];
        $apellido = $row['apellido'];
        $edad = $row['edad'];
        $sexo = $row['sexo'];
        $telefono = $row['telefono'];
        $direccion = $row['direccion'];
        $diagnostico = $row['diagnostico'];
        $fecha = $row['fecha_ingreso'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Paciente</title>
    <style>
        body { font-family: Arial; background: #f8fafc; padding: 40px; }
        form { background: white; padding: 30px; max-width: 500px; margin: auto; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 5px solid #f59e0b; }
        h2 { text-align: center; color: #1e3a8a; }
        input { width: 95%; padding: 10px; margin: 8px 0; border: 1px solid #cbd5e1; border-radius: 6px; }
        button { background: #f59e0b; color: white; padding: 12px; border: none; width: 100%; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background: #d97706; }
    </style>
</head>
<body>

    <form action="Actualizar.php?id_paciente=<?php echo $_GET['id_paciente']; ?>" method="POST">
        <h2>Modificar Expediente</h2>
        <input type="text" name="nombre" value="<?php echo $nombre; ?>" required>
        <input type="text" name="apellido" value="<?php echo $apellido; ?>" required>
        <input type="number" name="edad" value="<?php echo $edad; ?>" required>
        <input type="text" name="sexo" value="<?php echo $sexo; ?>">
        <input type="text" name="telefono" value="<?php echo $telefono; ?>">
        <input type="text" name="direccion" value="<?php echo $direccion; ?>">
        <input type="text" name="diagnostico" value="<?php echo $diagnostico; ?>">
        <input type="date" name="fecha_ingreso" value="<?php echo $fecha; ?>" required>
        <button type="submit">Actualizar Datos</button>
    </form>

</body>
</html>