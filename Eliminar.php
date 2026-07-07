<?php
include("conexion.php");

if(isset($_GET['id_paciente'])) {
    $id_paciente = $_GET['id_paciente'];

    // Sentencia SQL para eliminar
    $sql = "DELETE FROM pacientes WHERE id_paciente = $id_paciente";
    
    if(mysqli_query($conexion, $sql)) {
        header("Location: index.php");
    } else {
        echo "Error al eliminar el registro: " . mysqli_error($conexion);
    }
}
?>