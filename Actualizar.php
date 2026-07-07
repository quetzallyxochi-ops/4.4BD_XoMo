<?php
include("conexion.php");

if (isset($_GET['id_paciente'])) {
    $id_paciente = $_GET['id_paciente'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $diagnostico = $_POST['diagnostico'];
    $fecha = $_POST['fecha_ingreso'];

    // Sentencia SQL usando UPDATE
    $sql = "UPDATE pacientes SET 
            nombre = '$nombre', 
            apellido = '$apellido', 
            edad = '$edad', 
            sexo = '$sexo', 
            telefono = '$telefono', 
            direccion = '$direccion', 
            diagnostico = '$diagnostico', 
            fecha_ingreso = '$fecha' 
            WHERE id_paciente = $id_paciente";

    if(mysqli_query($conexion, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }
}
?>