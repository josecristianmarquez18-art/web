<?php
// Incluir archivo de conexión
include('conexion.php');

// Verificar que el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Escapar los datos para evitar inyecciones SQL
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $edad = $_POST['edad'];
    $lugar = mysqli_real_escape_string($conn, $_POST['lugar']);
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $ocupacion = mysqli_real_escape_string($conn, $_POST['ocupacion']);
    $escolaridad = mysqli_real_escape_string($conn, $_POST['escolaridad']);
    $estado_civil = mysqli_real_escape_string($conn, $_POST['estado_civil']);
    $domicilio = mysqli_real_escape_string($conn, $_POST['domicilio']);
    $estado = mysqli_real_escape_string($conn, $_POST['estado']);
    $municipio = mysqli_real_escape_string($conn, $_POST['municipio']);
    $telefono = $_POST['telefono'];
    $medico_familiar = mysqli_real_escape_string($conn, $_POST['medico_familiar']);
    $fecha_consulta = $_POST['fecha_consulta'];
    $motivo_consulta = mysqli_real_escape_string($conn, $_POST['motivo_consulta']);
    $peso = $_POST['peso'];
    $talla = $_POST['talla'];
    $temperatura = $_POST['temperatura'];
    $inflamatorias_s_n = mysqli_real_escape_string($conn, $_POST['inflamatorias_s_n']);
    $transmision_sexual = mysqli_real_escape_string($conn, $_POST['transmision_sexual']);
    $degenerativas = mysqli_real_escape_string($conn, $_POST['degenerativas']);
    $neoplasicas = mysqli_real_escape_string($conn, $_POST['neoplasicas']);
    $congenitas = mysqli_real_escape_string($conn, $_POST['congenitas']);
    $grupo_sanguineo = mysqli_real_escape_string($conn, $_POST['grupo_sanguineo']);
    $factor_rh = mysqli_real_escape_string($conn, $_POST['factor_rh']);
    $cartilla_vacunacion = $_POST['cartilla_vacunacion'];
    $adicciones = mysqli_real_escape_string($conn, $_POST['adicciones']);
    $auxiliares_higiene = $_POST['auxiliares_higiene'];
    $cual = mysqli_real_escape_string($conn, $_POST['cual']);

    // Convertir los checkboxes a 1 o 0 (true/false)
    $antibioticos = isset($_POST['antibioticos']) ? 1 : 0;
    $analgesicos = isset($_POST['analgesicos']) ? 1 : 0;
    $anestesicos = isset($_POST['anestesicos']) ? 1 : 0;
    $alimentos = isset($_POST['alimentos']) ? 1 : 0;

    $especifique_medicamentos = $_POST['especifique_medicamentos'];
    $hospitalizado = $_POST['hospitalizado'];
    $fecha_hospitalizacion = $_POST['fecha_hospitalizacion'];
    $motivo_hospitalizacion = $_POST['motivo_hospitalizacion'];
    
// FALTA...
    $exostosis = isset($_POST['exostosis']) ? 1 : 0;
    $endostosis = isset($_POST['endostosis']) ? 1 : 0;
    $dolicocefalico = isset($_POST['dolicocefalico'] ) ? 1 : 0;
    $mesocefalico = isset($_POST['mesocefalico']) ? 1 : 0;
    $braquicefalico = isset($_POST['braquicefalico']) ? 1 : 0;

    $transversales = isset($_POST['transversales']) ? 1 : 0;
    $longitudinales = isset($_POST['longitudinales']) ? 1 : 0;
    $concavo = isset($_POST['concavo']) ? 1 : 0;
    $convexo = isset($_POST['convexo']) ? 1 : 0;
    $recto = isset($_POST['recto']) ? 1 : 0;
    $normal = isset($_POST['normal']) ? 1 : 0;
    $palida = isset($_POST['palida']) ? 1 : 0;
    $cianotica = isset($_POST['cianotica']) ? 1 : 0;
    $enrojecida = isset($_POST['enrojecida']) ? 1 : 0;
    
    $hipotonicos = isset($_POST['hipotonicos']) ? 1 : 0;
    $hipertonicos = isset($_POST['hipertonicos']) ? 1 : 0;
    $espasticos = isset($_POST['espasticos']) ? 1 : 0;

    $cadena_ganglionar = $_POST['cadena_ganglionar'];

    $lateralidad = isset($_POST['lateralidad']) ? 1 : 0;
    $apertura = isset($_POST['apertura']) ? 1 : 0;
    $ruidos = isset($_POST['ruidos']) ? 1 : 0;

    $articulacioness = $_POST['articulacioness'];
    $chasquidos = $_POST['chasquidos'];
    $crepitacion = $_POST['crepitacion'];

    $dificultad_abrir_boca = $_POST['dificultad_abrir_boca'];
    $dolor_a_la_abertura = $_POST['dolor_a_la_abertura'];
    $fatiga_muscular = $_POST['fatiga_muscular'];
    $disminicion_abertura = $_POST['disminicion_abertura'];
    $desviacion_abertura_cierre = $_POST['desviacion_abertura_cierre'];

    $ganglios = isset($_POST['ganglios']) ? 1 : 0;
    $labio_interno = isset($_POST['labio_interno']) ? 1 : 0;
    $frenillos = isset($_POST['frenillos']) ? 1 : 0;
    $istmo_bucofaringe = isset($_POST['istmo_bucofaringe']) ? 1 : 0;

    $salivales = isset($_POST['salivales']) ? 1 : 0;
    $comisuras = isset($_POST['comisuras']) ? 1 : 0;
    $tercio_medio = isset($_POST['tercio_medio']) ? 1 : 0;
    $borso = isset($_POST['borso']) ? 1 : 0;

    $labio_externo = isset($_POST['labio_externo']) ? 1 : 0;
    $carrillos = isset($_POST['carrillos']) ? 1 : 0;
    $paladar_duro = isset($_POST['paladar_duro']) ? 1 : 0;
    $lengua_bordes = isset($_POST['lengua_bordes']) ? 1 : 0;
    $borde_bermellon = isset($_POST['borde_bermellon']) ? 1 : 0;
    $fondo_saco = isset($_POST['fondo_saco']) ? 1 : 0;
    $paladar_blando = isset($_POST['paladar_blando']) ? 1 : 0;
    $lengua_ventral = isset($_POST['lengua_ventral']) ? 1 : 0;
    $piso_boca = isset($_POST['piso_boca']) ? 1 : 0;
    $dientes = isset($_POST['dientes']) ? 1 : 0;
    $mucosa_borde_alveolar = isset($_POST['mucosa_borde_alveolar']) ? 1 : 0;
    $encia = isset($_POST['encia']) ? 1 : 0;





    // Preparar la consulta SQL para insertar los datos
    $sql = "INSERT INTO pacientes (
        nombre, edad, lugar, fecha_nacimiento, ocupacion, escolaridad, estado_civil,
        domicilio, estado, municipio, telefono, medico_familiar, fecha_consulta, motivo_consulta,
        peso, talla, temperatura, inflamatorias_s_n, transmision_sexual, degenerativas,
        neoplasicas, congenitas, grupo_sanguineo, factor_rh, cartilla_vacunacion,
        adicciones, auxiliares_higiene, cual, antibioticos, analgesicos, anestesicos, alimentos, 
        especifique_medicamentos, hospitalizado, fecha_hospitalizacion, motivo_hospitalizacion,
        exostosis, endostosis, dolicocefalico, mesocefalico, braquicefalico, transversales, 
        longitudinales, concavo, convexo, recto, normal, palida, cianotica, enrojecida,
        hipotonicos, hipertonicos, espasticos, cadena_ganglionar, lateralidad, apertura, ruidos,
        articulacioness, chasquidos, crepitacion, dificultad_abrir_boca, dolor_a_la_abertura, 
        fatiga_muscular, disminicion_abertura, desviacion_abertura_cierre, ganglios, 
        labio_interno, frenillos, istmo_bucofaringe, salivales, comisuras, tercio_medio,
        borso, labio_externo, carrillos, paladar_duro, lengua_bordes, borde_bermellon,
        fondo_saco, paladar_blando, lengua_ventral, piso_boca, dientes, mucosa_borde_alveolar,
        encia
    ) VALUES (
        '$nombre', '$edad', '$lugar', '$fecha_nacimiento', '$ocupacion', '$escolaridad', 
        '$estado_civil', '$domicilio', '$estado', '$municipio', '$telefono', '$medico_familiar', 
        '$fecha_consulta', '$motivo_consulta', '$peso', '$talla', '$temperatura', '$inflamatorias_s_n',
        '$transmision_sexual', '$degenerativas', '$neoplasicas', '$congenitas', '$grupo_sanguineo', 
        '$factor_rh', '$cartilla_vacunacion', '$adicciones', '$auxiliares_higiene', '$cual',
        '$antibioticos', '$analgesicos', '$anestesicos', '$alimentos', '$especifique_medicamentos',
        '$hospitalizado', '$fecha_hospitalizacion', '$motivo_hospitalizacion',
        '$exostosis', '$endostosis', '$dolicocefalico', '$mesocefalico', '$braquicefalico',
        '$transversales', '$longitudinales', '$concavo', '$convexo', '$recto', '$normal', 
        '$palida', '$cianotica', '$enrojecida', '$hipotonicos', '$hipertonicos', '$espasticos',
        '$cadena_ganglionar', '$lateralidad', '$apertura', '$ruidos', '$articulacioness', 
        '$chasquidos', '$crepitacion', '$dificultad_abrir_boca', '$dolor_a_la_abertura', 
        '$fatiga_muscular', '$disminicion_abertura', '$desviacion_abertura_cierre',
        '$ganglios', '$labio_interno', '$frenillos', '$istmo_bucofaringe', '$salivales', 
        '$comisuras', '$tercio_medio', '$borso', '$labio_externo', '$carrillos', '$paladar_duro', 
        '$lengua_bordes', '$borde_bermellon', '$fondo_saco', '$paladar_blando', '$lengua_ventral', 
        '$piso_boca', '$dientes', '$mucosa_borde_alveolar', '$encia'
    )";


    // Ejecutar la consulta
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php"); 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Cerrar la conexión
    $conn->close();
} else {
    echo "No se enviaron datos a través del formulario.";
}
?>
