<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Datos De Los Pacientes</title>


    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #2196F3;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .actions {
            text-align: center;
        }
        .action-btn {
            padding: 8px 16px;
            margin: 4px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 5px;
            text-align: center;
            display: inline-block;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .edit-btn {
            background-color: #007bff;
            color: white;
            text-decoration: none;
        }
        .edit-btn:hover {
            background-color: #0056b3;
        }
        .delete-btn {
            background-color: #dc3545;
            color: white;
            text-decoration: none;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
        .edit-btn, .delete-btn {
            width: 100px;
            text-align: center;
        }

        /* Estilo para el menú de navegación */
        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            display: inline-block;
            transition: color 0.3s ease, background-color 0.3s ease;
        }
        nav a:hover {
            color: #FFA500; /* Color del texto cuando se pasa el cursor */
            background-color: white; /* Fondo blanco al pasar el mouse */
        }
    </style>


</head>


<?php
// Incluir archivo de conexión
include('conexion.php');


// Menú de navegación
echo "
<nav style='background-color: #40E0D0; padding: 10px; text-align: center;'>
    <a href='index.php' style='color: black; text-decoration: none; padding: 10px 15px; transition: color 0.3s ease, background-color 0.3s ease;'>Regresar</a>
    <a href='verDatos.php' style='color: black; text-decoration: none; padding: 10px 15px; transition: color 0.3s ease, background-color 0.3s ease;'>Ver Datos</a>
</nav>
";

// Título
echo "<h1>Lista de Pacientes</h1>";

// Formulario de búsqueda
echo "
<form method='GET' action='' style='text-align: center; margin-top: 20px;'>
    <input type='text' name='buscar' placeholder='Buscar por nombre...' style='padding: 10px; width: 250px; margin-bottom: 20px;' />
    <button type='submit' style='padding: 10px;'>Buscar</button>
</form>
";

// Recoger el valor de búsqueda
$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : ''; 

// Preparar la consulta SQL para obtener los datos con búsqueda opcional
$sql = "SELECT * FROM pacientes WHERE nombre LIKE '%$buscar%'"; // Consulta con filtro de búsqueda
$result = $conn->query($sql);

// Verificar si la consulta devolvió resultados
if ($result->num_rows > 0) {

    
     
    // Iniciar una tabla para mostrar los resultados
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Lugar</th>
                <th>Fecha de Nacimiento</th>
                <th>Ocupación</th>
                <th>Escolaridad</th>
                <th>Estado Civil</th>
                <th>Domicilio (Calle, Col. Numero)</th>
                <th>Estado</th>
                <th>Municipio</th>
                <th>Teléfono</th>
                <th>Nombre de Médico Familiar</th>
                <th>Fecha de Última Consulta</th>
                <th>Motivo de Última Consulta</th>
                <th>Peso</th>
                <th>Talla</th>
                <th>Temperatura</th>
                <th>Enfermedades Inflamatorias e Infecciosas No Transmisibles</th>
                <th>Enfermedades de Trasmisión Sexual</th>
                <th>Enfermedades Degenerativas</th>
                <th>Enfermedades Neoplásicas</th>
                <th>Enfermedades Congénitas</th>
                <th>Grupo Sanguíneo</th>
                <th>Factor RH</th>
                <th>¿Cuenta con Cartilla de Vacunación?</th>
                <th>Adicciones (Tabaco, Alcohol)</th>
                <th>¿Utiliza Auxiliares de Higiene Bucal?</th>
                <th>¿Cual?</th>
                <th>Antibióticos</th>
                <th>Analgésicos</th>
                <th>Anestésicos</th>
                <th>Alimentos</th>
                <th>Especifique</th>
                <th>¿Ha sido hospitalizado?</th>
                <th>Fecha</th>
                <th>Motivo de Hospitalización</th>
                <th>Exostosis</th>
                <th>Endostosis</th>
                <th>Dolicocefálico</th>
                <th>Mesocefálico</th>
                <th>Braquicefálico</th>
                <th>Transversales</th>
                <th>Longitudinales</th>
                <th>Cóncavo</th>
                <th>Convexo</th>
                <th>Recto</th>
                <th>Normal</th>
                <th>Pálida</th>
                <th>Cianótica</th>
                <th>Enrojecida</th>
                <th>Hipotónicos</th>
                <th>Hipertónicos</th>
                <th>Espásticos</th>
                <th>Cuello: Se palpa la cadena ganglionar</th>
                <th>Lateralidad</th>
                <th>Apertura</th>
                <th>Ruidos</th>
                <th>Si/No</th>
                <th>Chasquidos</th>
                <th>Crepitacion</th>
                <th>Dificultad para abrir la boca</th>
                <th>Dolor a la abertura o movimientos de lateralidad</th>
                <th>Fatiga o dolor muscular</th>
                <th>Disminución de la abertura</th>
                <th>Desviación a la abertura cierre</th>
                <th>Ganglios</th>
                <th>Labio interno</th>
                <th>Frenillos</th>
                <th>Istmo Bucofaringe</th>
                <th>Glándulas Salivales</th>
                <th>Comisuras</th>
                <th>Lengua Tercio Medio</th>
                <th>Lengua Borso</th>
                <th>Labio Externo</th>
                <th>Carrillos</th>
                <th>Paladar Duro</th>
                <th>Lengua Bordes</th>
                <th>Borde Bermellón</th>
                <th>Fondo de Saco</th>
                <th>Paladar Blando</th>
                <th>Lengua Ventral</th>
                <th>Piso de la boca</th>
                <th>Dientes</th>
                <th>Mucosa del Borde Alveolar</th>
                <th>encia</th>
                <th>Acciones</th>
            </tr>";
    
    // Recorrer los resultados y mostrar cada registro en una fila de la tabla
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . $row['id'] . "</td>
                <td>" . $row['nombre'] . "</td>
                <td>" . $row['edad'] . "</td>
                <td>" . $row['lugar'] . "</td>
                <td>" . $row['fecha_nacimiento'] . "</td>
                <td>" . $row['ocupacion'] . "</td>
                <td>" . $row['escolaridad'] . "</td>
                <td>" . $row['estado_civil'] . "</td>
                <td>" . $row['domicilio'] . "</td>
                <td>" . $row['estado'] . "</td>
                <td>" . $row['municipio'] . "</td>
                <td>" . $row['telefono'] . "</td>
                <td>" . $row['medico_familiar'] . "</td>
                <td>" . $row['fecha_consulta'] . "</td>
                <td>" . $row['motivo_consulta'] . "</td>
                <td>" . $row['peso'] . "</td>
                <td>" . $row['talla'] . "</td>
                <td>" . $row['temperatura'] . "</td>
                <td>" . $row['inflamatorias_s_n'] . "</td>
                <td>" . $row['transmision_sexual'] . "</td>
                <td>" . $row['degenerativas'] . "</td>
                <td>" . $row['neoplasicas'] . "</td>
                <td>" . $row['congenitas'] . "</td>
                <td>" . $row['grupo_sanguineo'] . "</td>
                <td>" . $row['factor_rh'] . "</td>
                <td>" . $row['cartilla_vacunacion'] . "</td>
                <td>" . $row['adicciones'] . "</td>
                <td>" . $row['auxiliares_higiene'] . "</td>
                <td>" . $row['cual'] . "</td>
                <td>" . $row['antibioticos'] . "</td>
                <td>" . $row['analgesicos'] . "</td>
                <td>" . $row['anestesicos'] . "</td>
                <td>" . $row['alimentos'] . "</td>
                <td>" . $row['especifique_medicamentos'] . "</td>
                <td>" . $row['hospitalizado'] . "</td>
                <td>" . $row['fecha_hospitalizacion'] . "</td>
                <td>" . $row['motivo_hospitalizacion'] . "</td>
                <td>" . $row['exostosis'] . "</td>
                <td>" . $row['endostosis'] . "</td>
                <td>" . $row['dolicocefalico'] . "</td>
                <td>" . $row['mesocefalico'] . "</td>
                <td>" . $row['braquicefalico'] . "</td>
                <td>" . $row['transversales'] . "</td>
                <td>" . $row['longitudinales'] . "</td>
                <td>" . $row['concavo'] . "</td>
                <td>" . $row['convexo'] . "</td>
                <td>" . $row['recto'] . "</td>
                <td>" . $row['normal'] . "</td>
                <td>" . $row['palida'] . "</td>
                <td>" . $row['cianotica'] . "</td>
                <td>" . $row['enrojecida'] . "</td>
                <td>" . $row['hipotonicos'] . "</td>
                <td>" . $row['hipertonicos'] . "</td>
                <td>" . $row['espasticos'] . "</td>
                <td>" . $row['cadena_ganglionar'] . "</td>
                <td>" . $row['lateralidad'] . "</td>
                <td>" . $row['apertura'] . "</td>
                <td>" . $row['ruidos'] . "</td>
                <td>" . $row['articulacioness'] . "</td>
                <td>" . $row['chasquidos'] . "</td>
                <td>" . $row['crepitacion'] . "</td>
                <td>" . $row['dificultad_abrir_boca'] . "</td>
                <td>" . $row['dolor_a_la_abertura'] . "</td>
                <td>" . $row['fatiga_muscular'] . "</td>
                <td>" . $row['disminicion_abertura'] . "</td>
                <td>" . $row['desviacion_abertura_cierre'] . "</td>
                <td>" . $row['ganglios'] . "</td>
                <td>" . $row['labio_interno'] . "</td>
                <td>" . $row['frenillos'] . "</td>
                <td>" . $row['istmo_bucofaringe'] . "</td>
                <td>" . $row['salivales'] . "</td>
                <td>" . $row['comisuras'] . "</td>
                <td>" . $row['tercio_medio'] . "</td>
                <td>" . $row['borso'] . "</td>
                <td>" . $row['labio_externo'] . "</td>
                <td>" . $row['carrillos'] . "</td>
                <td>" . $row['paladar_duro'] . "</td>
                <td>" . $row['lengua_bordes'] . "</td>
                <td>" . $row['borde_bermellon'] . "</td>
                <td>" . $row['fondo_saco'] . "</td>
                <td>" . $row['paladar_blando'] . "</td>
                <td>" . $row['lengua_ventral'] . "</td>
                <td>" . $row['piso_boca'] . "</td>
                <td>" . $row['dientes'] . "</td>
                <td>" . $row['mucosa_borde_alveolar'] . "</td>
                <td>" . $row['encia'] . "</td>
                 <td class='actions'>
                    <a href='editar.php?id=" . $row['id'] . "' class='action-btn edit-btn'>Editar</a>
                    <a href='#' onclick='confirmarEliminacion(" . $row['id'] . ")' class='action-btn delete-btn'>Eliminar</a>
                </td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No hay registros disponibles.";
}

// Cerrar la conexión
$conn->close();
?>


<script type="text/javascript">
    function confirmarEliminacion(id) {
        // Mostrar un cuadro de confirmación
        if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
            // Si el usuario confirma, redirigimos a la página de eliminación con el ID
            window.location.href = 'eliminar.php?id=' + id;
        } else {
            // Si el usuario cancela, no hacemos nada
            return false;
        }
    }
</script>