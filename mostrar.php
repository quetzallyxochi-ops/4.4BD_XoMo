<?php
include("conexion.php");

// 1. Ejecutar la consulta
$query = "SELECT * FROM pacientes";
$resultado = mysqli_query($conexion, $query);

// 2. Verificar si hubo un error en la consulta SQL
if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

// 3. Verificar si la tabla está vacía
if (mysqli_num_rows($resultado) == 0) {
    echo "<tr><td colspan='9' style='text-align:center; color:#64748b;'>No hay pacientes registrados en este momento.</td></tr>";
} else {
    // 4. Recorrer los datos
    while ($row = mysqli_fetch_array($resultado)) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
            <td><?php echo htmlspecialchars($row['apellido']); ?></td>
            <td><?php echo htmlspecialchars($row['edad']); ?></td>
            <td><?php echo htmlspecialchars($row['sexo']); ?></td>
            <td><?php echo htmlspecialchars($row['telefono']); ?></td>
            <td><?php echo htmlspecialchars($row['direccion']); ?></td>
            <td><?php echo htmlspecialchars($row['diagnostico']); ?></td>
            <td><?php echo htmlspecialchars($row['fecha_ingreso']); ?></td>
            <td>
                <a href="Editar.php?id_paciente=<?php echo $row['id_paciente']; ?>" class="btn btn-edit">Editar</a>
                <a href="Eliminar.php?id_paciente=<?php echo $row['id_paciente']; ?>" class="btn btn-delete" onclick="return confirm('¿Seguro que deseas eliminar este paciente?')">Eliminar</a>
            </td>
        </tr>
        <?php
    }
}
?>