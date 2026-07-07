
<?php

include("conexion.php");

$nombre=$_POST['nombre'];

$apellido=$_POST['apellido'];

$edad=$_POST['edad'];

$sexo=$_POST['sexo'];

$telefono=$_POST['telefono'];

$direccion=$_POST['direccion'];

$diagnostico=$_POST['diagnostico'];

$fecha=$_POST['fecha_ingreso'];

$sql="INSERT INTO pacientes

(nombre,apellido,edad,sexo,telefono,direccion,diagnostico,fecha_ingreso)

VALUES

('$nombre','$apellido','$edad','$sexo','$telefono','$direccion','$diagnostico','$fecha')";

mysqli_query($conexion,$sql);

header("Location:index.php");

?>
