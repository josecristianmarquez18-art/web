<?php
// Incluir archivo de conexión
include('conexion.php');

// Verificar si se ha enviado el ID del paciente a eliminar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Preparar la consulta SQL para eliminar el paciente
    $sql_delete = "DELETE FROM pacientes WHERE id = $id";
    
    if ($conn->query($sql_delete) === TRUE) {
        echo "Paciente eliminado correctamente.";
        
        header("Location: VerDatos.php");
        exit;
    } else {
        echo "Error al eliminar el paciente: " . $conn->error;
    }
} else {
    echo "ID no especificado.";
}

// Cerrar la conexión
$conn->close();
?>
