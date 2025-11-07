<?php
// Incluir archivo de conexión
include('conexion.php');

// Verificar si se ha enviado el ID del paciente a editar
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Preparar la consulta SQL para obtener los datos del paciente
    $sql = "SELECT * FROM pacientes WHERE id = $id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Obtener los datos del paciente
        $row = $result->fetch_assoc();
    } else {
        echo "Paciente no encontrado.";
        exit;
    }
} else {
    echo "ID no especificado.";
    header("Location: verDatos.php?error=ID_no_especificado");
    exit;
}

// Verificar si el formulario de edición ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $lugar = $_POST['lugar'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $ocupacion = $_POST['ocupacion'];
    $escolaridad = $_POST['escolaridad'];
    $estado_civil = $_POST['estado_civil'];
    $domicilio = $_POST['domicilio'];
    $estado = $_POST['estado'];
    $municipio = $_POST['municipio'];
    $telefono = $_POST['telefono'];
    $medico_familiar = $_POST['medico_familiar'];
    $fecha_consulta = $_POST['fecha_consulta'];
    $motivo_consulta = $_POST['motivo_consulta'];
    $peso = $_POST['peso'];
    $talla = $_POST['talla'];
    $temperatura = $_POST['temperatura'];
    $inflamatorias_s_n = $_POST['inflamatorias_s_n'];
    $transmision_sexual = $_POST['transmision_sexual'];
    $degenerativas = $_POST['degenerativas'];
    $neoplasicas = $_POST['neoplasicas'];
    $congenitas  = $_POST['congenitas'];
    $grupo_sanguineo = $_POST['grupo_sanguineo'];
    $factor_rh = $_POST['factor_rh'];
    $cartilla_vacunacion = $_POST['cartilla_vacunacion'];
    $adicciones = $_POST['adicciones'];
    $auxiliares_higiene = $_POST['auxiliares_higiene'];
    $cual = $_POST['cual'];
    $antibioticos = $_POST['antibioticos'];
    $analgesicos = $_POST['analgesicos'];
    $anestesicos = $_POST['anestesicos'];
    $alimentos = $_POST['alimentos'];
    $especifique_medicamentos = $_POST['especifique_medicamentos'];
    $hospitalizado = $_POST['hospitalizado'];
    $fecha_hospitalizacion = $_POST['fecha_hospitalizacion'];
    $motivo_hospitalizacion = $_POST['motivo_hospitalizacion'];
    $exostosis = $_POST['exostosis'];
    $endostosis = $_POST['endostosis'];
    $dolicocefalico = $_POST['dolicocefalico'];
    $mesocefalico = $_POST['mesocefalico'];
    $braquicefalico = $_POST['braquicefalico'];
    $transversales = $_POST['transversales'];
    $longitudinales = $_POST['longitudinales'];
    $concavo = $_POST['concavo'];
    $convexo = $_POST['convexo'];
    $recto = $_POST['recto'];
    $normal = $_POST['normal'];
    $palida = $_POST['palida'];
    $cianotica = $_POST['cianotica'];
    $enrojecida = $_POST['enrojecida'];
    $hipotonicos = $_POST['hipotonicos'];
    $hipertonicos = $_POST['hipertonicos'];
    $espasticos = $_POST['espasticos'];
    $cadena_ganglionar = $_POST['cadena_ganglionar'];
    $lateralidad = $_POST['lateralidad'];
    $apertura = $_POST['apertura'];
    $ruidos = $_POST['ruidos'];
    $articulacioness = $_POST['articulacioness'];
    $chasquidos = $_POST['chasquidos'];
    $crepitacion = $_POST['crepitacion'];
    $dificultad_abrir_boca = $_POST['dificultad_abrir_boca'];
    $dolor_a_la_abertura = $_POST['dolor_a_la_abertura'];
    $fatiga_muscular = $_POST['fatiga_muscular'];
    $disminicion_abertura = $_POST['disminicion_abertura'];
    $desviacion_abertura_cierre = $_POST['desviacion_abertura_cierre'];
    $ganglios = $_POST['ganglios'];
    $labio_interno = $_POST['labio_interno'];
    $frenillos = $_POST['frenillos'];
    $istmo_bucofaringe = $_POST['istmo_bucofaringe'];
    $salivales = $_POST['salivales'];
    $comisuras = $_POST['comisuras'];
    $tercio_medio = $_POST['tercio_medio'];
    $borso = $_POST['borso'];
    $labio_externo = $_POST['labio_externo'];
    $carrillos = $_POST['carrillos'];
    $paladar_duro = $_POST['paladar_duro'];
    $lengua_bordes = $_POST['lengua_bordes'];
    $borde_bermellon = $_POST['borde_bermellon'];
    $fondo_saco = $_POST['fondo_saco'];
    $paladar_blando = $_POST['paladar_blando'];
    $lengua_ventral = $_POST['lengua_ventral'];
    $piso_boca = $_POST['piso_boca'];
    $dientes = $_POST['dientes'];
    $mucosa_borde_alveolar = $_POST['mucosa_borde_alveolar'];
    $encia = $_POST['encia'];




    // Preparar la consulta SQL para actualizar los datos
    $sql_update = "UPDATE pacientes SET 
        nombre = '$nombre',
        edad = '$edad',
        lugar = '$lugar',
        fecha_nacimiento = '$fecha_nacimiento',
        ocupacion = '$ocupacion',
        escolaridad = '$escolaridad',
        estado_civil = '$estado_civil',
        domicilio = '$domicilio',
        estado = '$estado',
        municipio = '$municipio',
        telefono = '$telefono',
        medico_familiar = '$medico_familiar',
        fecha_consulta = '$fecha_consulta',
        motivo_consulta = '$motivo_consulta',
        peso = '$peso',
        talla = '$talla',
        temperatura = '$temperatura',
        inflamatorias_s_n = '$inflamatorias_s_n',
        transmision_sexual = '$transmision_sexual',
        degenerativas = '$degenerativas',
        neoplasicas = '$neoplasicas',
        congenitas = '$congenitas',
        grupo_sanguineo = '$grupo_sanguineo',
        factor_rh = '$factor_rh',
        cartilla_vacunacion = '$cartilla_vacunacion',
        adicciones = '$adicciones',
        auxiliares_higiene = '$auxiliares_higiene',
        cual = '$cual',
        antibioticos = '$antibioticos',
        analgesicos = '$analgesicos', 
        anestesicos = '$anestesicos',
        alimentos = '$alimentos',
        especifique_medicamentos = '$especifique_medicamentos',
        hospitalizado = '$hospitalizado', 
        fecha_hospitalizacion = '$fecha_hospitalizacion',
        motivo_hospitalizacion = '$motivo_hospitalizacion',
        exostosis = '$exostosis', 
        endostosis = '$endostosis',
        dolicocefalico = '$dolicocefalico',
        mesocefalico = '$mesocefalico', 
        braquicefalico = '$braquicefalico',
        transversales = '$transversales', 
        longitudinales = '$longitudinales',
        concavo = '$concavo',
        convexo = '$convexo',
        recto = '$recto',
        normal = '$normal',
        palida = '$palida',
        cianotica = '$cianotica',
        enrojecida = '$enrojecida',
        hipotonicos = '$hipotonicos',
        hipertonicos = '$hipertonicos',
        espasticos = '$espasticos',
        cadena_ganglionar = '$cadena_ganglionar',
        lateralidad = '$lateralidad',
        apertura = '$apertura',
        ruidos = '$ruidos', 
        articulacioness = '$articulacioness',
        chasquidos = '$chasquidos',
        crepitacion = '$crepitacion',
        dificultad_abrir_boca = '$dificultad_abrir_boca',
        dolor_a_la_abertura = '$dolor_a_la_abertura',
        fatiga_muscular = '$fatiga_muscular',
        disminicion_abertura = '$disminicion_abertura',
        desviacion_abertura_cierre = '$desviacion_abertura_cierre',
        ganglios = '$ganglios',
        labio_interno = '$labio_interno',
        frenillos = '$frenillos',
        istmo_bucofaringe = '$istmo_bucofaringe',
        salivales = '$salivales',
        comisuras = '$comisuras',
        tercio_medio = '$tercio_medio',
        borso = '$borso', 
        labio_externo = '$labio_externo',
        carrillos = '$carrillos',
        paladar_duro = '$paladar_duro',
        lengua_bordes = '$lengua_bordes',
        borde_bermellon = '$borde_bermellon',
        fondo_saco = '$fondo_saco',
        paladar_blando = '$paladar_blando',
        lengua_ventral = '$lengua_ventral', 
        piso_boca = '$piso_boca',
        dientes = '$dientes',
        mucosa_borde_alveolar = '$mucosa_borde_alveolar',
        encia = '$encia'
        WHERE id = $id";

    // Ejecutar la actualización y verificar si fue exitosa
    if ($conn->query($sql_update) === TRUE) {
        echo "Datos actualizados correctamente.";
        // Redirigir a la página de visualización 
        header("Location: editar.php");
        exit;
    } else {
        echo "Error al actualizar los datos: " . $conn->error;
    }
}
?>

<!-- Formulario para editar el paciente -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Paciente</title>
    <style>
        /* Estilos para el formulario */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="number"], input[type="date"], input[type="submit"] {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
            box-sizing: border-box;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Paciente</h2>

    <!-- Formulario de edición -->
    <form method="POST">

        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($row['nombre']); ?>" required>
        </div>

        <div class="form-group">
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad" value="<?php echo htmlspecialchars($row['edad']); ?>" required>
        </div>

        <div class="form-group">
            <label for="lugar">Lugar:</label>
            <input type="text" id="lugar" name="lugar" value="<?php echo htmlspecialchars($row['lugar']); ?>" required>
        </div>

        <div class="form-group">
            <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($row['fecha_nacimiento']); ?>" required>
        </div>

        <div class="form-group">
            <label for="ocupacion">Ocupación:</label>
            <input type="text" id="ocupacion" name="ocupacion" value="<?php echo htmlspecialchars($row['ocupacion']); ?>">
        </div>

        <div class="form-group">
            <label for="escolaridad">Escolaridad:</label>
            <input type="text" id="escolaridad" name="escolaridad" value="<?php echo htmlspecialchars($row['escolaridad']); ?>">
        </div>

        <div class="form-group">
            <label for="estado_civil">Estado Civil:</label>
            <input type="text" id="estado_civil" name="estado_civil" value="<?php echo htmlspecialchars($row['estado_civil']); ?>" required>
        </div>

        <div class="form-group">
            <label for="domicilio">Domicilio (Calle, Col. Numero):</label>
            <input type="text" id="domicilio" name="domicilio" value="<?php echo htmlspecialchars($row['domicilio']); ?>" required>
        </div>

        <div class="form-group">
            <label for="estado">Estado:</label>
            <input type="text" id="estado" name="estado" value="<?php echo htmlspecialchars($row['estado']); ?>" required>
        </div>

        <div class="form-group">
            <label for="municipio">Municipio:</label>
            <input type="text" id="municipio" name="municipio" value="<?php echo htmlspecialchars($row['municipio']); ?>" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($row['telefono']); ?>" required>
        </div>

        <div class="form-group">
            <label for="medico_familiar">Nombre de Médico Familiar:</label>
            <input type="text" id="medico_familiar" name="medico_familiar" value="<?php echo htmlspecialchars($row['medico_familiar']); ?>" required>
        </div>

        <div class="form-group">
            <label for="fecha_consulta">Fecha de Última Consulta (Odontología):</label>
            <input type="text" id="fecha_consulta" name="fecha_consulta" value="<?php echo htmlspecialchars($row['fecha_consulta']); ?>" required>
        </div>

        <div class="form-group">
            <label for="motivo_consulta">Motivo de Última Consulta (Odontología):</label>
            <input type="text" id="motivo_consulta" name="motivo_consulta" value="<?php echo htmlspecialchars($row['motivo_consulta']); ?>" required>
        </div>

        <div class="form-group">
            <label for="peso">Peso (kg):</label>
            <input type="number" id="peso" name="peso" value="<?php echo htmlspecialchars($row['peso']); ?>" required>
        </div>

        <div class="form-group">
            <label for="talla">Talla (cm):</label>
            <input type="number" id="talla" name="talla" value="<?php echo htmlspecialchars($row['talla']); ?>" required>
        </div>

        <div class="form-group">
            <label for="temperatura">Temperatura (°C):</label>
            <input type="number" id="temperatura" name="temperatura" value="<?php echo htmlspecialchars($row['temperatura']); ?>" required>
        </div>

        <div class="form-group">
            <label for="inflamatorias_s_n">Enfermedades Inflamatorias e Infecciosas No Transmisibles:</label>
            <input type="text" id="inflamatorias_s_n" name="inflamatorias_s_n" value="<?php echo htmlspecialchars($row['inflamatorias_s_n']); ?>" required>
        </div>

        <div class="form-group">
            <label for="transmision_sexual">Enfermedades de Trasmisión Sexual:</label>
            <input type="text" id="transmision_sexual" name="transmision_sexual" value="<?php echo htmlspecialchars($row['transmision_sexual']); ?>" required>
        </div>

        <div class="form-group">
            <label for="degenerativas">Enfermedades Degenerativas:</label>
            <input type="text" id="degenerativas" name="degenerativas" value="<?php echo htmlspecialchars($row['degenerativas']); ?>" required>
        </div>

        <div class="form-group">
            <label for="neoplasicas">Enfermedades Neoplásicas:</label>
            <input type="text" id="neoplasicas" name="neoplasicas" value="<?php echo htmlspecialchars($row['neoplasicas']); ?>" required>
        </div>

        <div class="form-group">
            <label for="congenitas">Enfermedades Congénitas:</label>
            <input type="text" id="congenitas" name="congenitas" value="<?php echo htmlspecialchars($row['congenitas']); ?>" required>
        </div>

        <div class="form-group">
            <label for="grupo_sanguineo">Grupo Sanguíneo:</label>
            <input type="text" id="grupo_sanguineo" name="grupo_sanguineo" value="<?php echo htmlspecialchars($row['grupo_sanguineo']); ?>" required>
        </div>

        <div class="form-group">
            <label for="factor_rh">Factor RH:</label>
            <input type="text" id="factor_rh" name="factor_rh" value="<?php echo htmlspecialchars($row['factor_rh']); ?>" required>
        </div>

        <div class="form-group">
            <label for="cartilla_vacunacion">¿Cuenta con Cartilla de Vacunación?</label>
            <input type="text" id="cartilla_vacunacion" name="cartilla_vacunacion" value="<?php echo htmlspecialchars($row['cartilla_vacunacion']); ?>" required>
        </div>

        <div class="form-group">
            <label for="adicciones">Adicciones (Tabaco, Alcohol):</label>
            <input type="text" id="adicciones" name="adicciones" value="<?php echo htmlspecialchars($row['adicciones']); ?>" required>
        </div>

        <div class="form-group">
            <label for="auxiliares_higiene">¿Utiliza Auxiliares de Higiene Bucal?</label>
            <input type="text" id="auxiliares_higiene" name="auxiliares_higiene" value="<?php echo htmlspecialchars($row['auxiliares_higiene']); ?>" required>
        </div>

        <div class="form-group">
            <label for="cual">¿Cual?:</label>
            <input type="text" id="cual" name="cual" value="<?php echo htmlspecialchars($row['cual']); ?>" required>
        </div>

        <div class="form-group">
            <label for="antibioticos">Antibióticos</label>
            <input type="number" id="antibioticos" name="antibioticos" value="<?php echo htmlspecialchars($row['antibioticos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="analgesicos">Analgésicos</label>
            <input type="number" id="analgesicos" name="analgesicos" value="<?php echo htmlspecialchars($row['analgesicos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="anestesicos">Anestésicos</label>
            <input type="number" id="anestesicos" name="anestesicos" value="<?php echo htmlspecialchars($row['anestesicos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="alimentos">Alimentos</label>
            <input type="number" id="alimentos" name="alimentos" value="<?php echo htmlspecialchars($row['alimentos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="especifique_medicamentos">Especifique</label>
            <input type="text" id="especifique_medicamentos" name="especifique_medicamentos" value="<?php echo htmlspecialchars($row['especifique_medicamentos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="hospitalizado">¿Ha sido hospitalizado?</label>
            <input type="text" id="hospitalizado" name="hospitalizado" value="<?php echo htmlspecialchars($row['hospitalizado']); ?>" required>
        </div>

        <div class="form-group">
            <label for="fecha_hospitalizacion">Fecha:</label>
            <input type="date" id="fecha_hospitalizacion" name="fecha_hospitalizacion" value="<?php echo htmlspecialchars($row['fecha_hospitalizacion']); ?>" required>
        </div>

        <div class="form-group">
            <label for="motivo_hospitalizacion">Motivo de Hospitalización:</label>
            <input type="text" id="motivo_hospitalizacion" name="motivo_hospitalizacion" value="<?php echo htmlspecialchars($row['motivo_hospitalizacion']); ?>" required>
        </div>

        <div class="form-group">
            <label for="exostosis">Exostosis</label>
            <input type="number" id="exostosis" name="exostosis" value="<?php echo htmlspecialchars($row['exostosis']); ?>" required>
        </div>

        <div class="form-group">
            <label for="endostosis">Endostosis</label>
            <input type="number" id="endostosis" name="endostosis" value="<?php echo htmlspecialchars($row['endostosis']); ?>" required>
        </div>

        <div class="form-group">
            <label for="dolicocefalico">Dolicocefálico</label>
            <input type="number" id="dolicocefalico" name="dolicocefalico" value="<?php echo htmlspecialchars($row['dolicocefalico']); ?>" required>
        </div>

        <div class="form-group">
            <label for="mesocefalico">Mesocefálico</label>
            <input type="number" id="mesocefalico" name="mesocefalico" value="<?php echo htmlspecialchars($row['mesocefalico']); ?>" required>
        </div>

        <div class="form-group">
            <label for="braquicefalico">Braquicefálico</label>
            <input type="number" id="braquicefalico" name="braquicefalico" value="<?php echo htmlspecialchars($row['braquicefalico']); ?>" required>
        </div>

        <div class="form-group">
            <label for="transversales">Transversales</label>
            <input type="number" id="transversales" name="transversales" value="<?php echo htmlspecialchars($row['transversales']); ?>" required>
        </div>

        <div class="form-group">
            <label for="longitudinales">Longitudinales</label>
            <input type="number" id="longitudinales" name="longitudinales" value="<?php echo htmlspecialchars($row['longitudinales']); ?>" required>
        </div>

        <div class="form-group">
            <label for="concavo">Cóncavo</label>
            <input type="number" id="concavo" name="concavo" value="<?php echo htmlspecialchars($row['concavo']); ?>" required>
        </div>

        <div class="form-group">
            <label for="convexo">Convexo</label>
            <input type="number" id="convexo" name="convexo" value="<?php echo htmlspecialchars($row['convexo']); ?>" required>
        </div>

        <div class="form-group">
            <label for="recto">Recto</label>
            <input type="number" id="recto" name="recto" value="<?php echo htmlspecialchars($row['recto']); ?>" required>
        </div>

        <div class="form-group">
            <label for="normal">Normal</label>
            <input type="number" id="normal" name="normal" value="<?php echo htmlspecialchars($row['normal']); ?>" required>
        </div>

        <div class="form-group">
            <label for="palida">Pálida</label>
            <input type="number" id="palida" name="palida" value="<?php echo htmlspecialchars($row['palida']); ?>" required>
        </div>

        <div class="form-group">
            <label for="cianotica">Cianótica</label>
            <input type="number" id="cianotica" name="cianotica" value="<?php echo htmlspecialchars($row['cianotica']); ?>" required>
        </div>

        <div class="form-group">
            <label for="enrojecida">Enrojecida</label>
            <input type="number" id="enrojecida" name="enrojecida" value="<?php echo htmlspecialchars($row['enrojecida']); ?>" required>
        </div>

        <div class="form-group">
            <label for="hipotonicos">Hipotónicos</label>
            <input type="number" id="hipotonicos" name="hipotonicos" value="<?php echo htmlspecialchars($row['hipotonicos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="hipertonicos">Hipertónicos</label>
            <input type="number" id="hipertonicos" name="hipertonicos" value="<?php echo htmlspecialchars($row['hipertonicos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="espasticos">Espásticos</label>
            <input type="number" id="espasticos" name="espasticos" value="<?php echo htmlspecialchars($row['espasticos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="cadena_ganglionar">Cuello: Se palpa la cadena ganglionar</label>
            <input type="text" id="cadena_ganglionar" name="cadena_ganglionar" value="<?php echo htmlspecialchars($row['cadena_ganglionar']); ?>" required>
        </div>

        <div class="form-group">
            <label for="lateralidad">Lateralidad</label>
            <input type="number" id="lateralidad" name="lateralidad" value="<?php echo htmlspecialchars($row['lateralidad']); ?>" required>
        </div>

        <div class="form-group">
            <label for="apertura">Apertura</label>
            <input type="number" id="apertura" name="apertura" value="<?php echo htmlspecialchars($row['apertura']); ?>" required>
        </div>

        <div class="form-group">
            <label for="ruidos">Ruidos</label>
            <input type="number" id="ruidos" name="ruidos" value="<?php echo htmlspecialchars($row['ruidos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="articulacioness">Articulaciones</label>
            <input type="text" id="articulacioness" name="articulacioness" value="<?php echo htmlspecialchars($row['articulacioness']); ?>" required>
        </div>

        <div class="form-group">
            <label for="chasquidos">Chasquidos:</label>
            <input type="text" id="chasquidos" name="chasquidos" value="<?php echo htmlspecialchars($row['chasquidos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="crepitacion">Crepitación:</label>
            <input type="text" id="crepitacion" name="crepitacion" value="<?php echo htmlspecialchars($row['crepitacion']); ?>" required>
        </div>

        <div class="form-group">
            <label for="dificultad_abrir_boca">Dificultad para abrir la boca:</label>
            <input type="text" id="dificultad_abrir_boca" name="dificultad_abrir_boca" value="<?php echo htmlspecialchars($row['dificultad_abrir_boca']); ?>" required>
        </div>

        <div class="form-group">
            <label for="dolor_a_la_abertura">Dolor a la abertura o movimientos de lateralidad:</label>
            <input type="text" id="dolor_a_la_abertura" name="dolor_a_la_abertura" value="<?php echo htmlspecialchars($row['dolor_a_la_abertura']); ?>" required>
        </div>

        <div class="form-group">
            <label for="fatiga_muscular">Fatiga o dolor muscular:</label>
            <input type="text" id="fatiga_muscular" name="fatiga_muscular" value="<?php echo htmlspecialchars($row['fatiga_muscular']); ?>" required>
        </div>

        <div class="form-group">
            <label for="disminicion_abertura">Disminución de la abertura:</label>
            <input type="text" id="disminicion_abertura" name="disminicion_abertura" value="<?php echo htmlspecialchars($row['disminicion_abertura']); ?>" required>
        </div>

        <div class="form-group">
            <label for="desviacion_abertura_cierre">Desviación a la abertura cierre:</label>
            <input type="text" id="desviacion_abertura_cierre" name="desviacion_abertura_cierre" value="<?php echo htmlspecialchars($row['desviacion_abertura_cierre']); ?>" required>
        </div>


        <div class="form-group">
            <label for="ganglios">Ganglios</label>
            <input type="number" id="ganglios" name="ganglios" value="<?php echo htmlspecialchars($row['ganglios']); ?>" required>
        </div>

        <div class="form-group">
            <label for="labio_interno">Labio interno</label>
            <input type="number" id="labio_interno" name="labio_interno" value="<?php echo htmlspecialchars($row['labio_interno']); ?>" required>
        </div>

        <div class="form-group">
            <label for="frenillos">Frenillos</label>
            <input type="number" id="frenillos" name="frenillos" value="<?php echo htmlspecialchars($row['frenillos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="istmo_bucofaringe">Istmo Bucofaringe</label>
            <input type="number" id="istmo_bucofaringe" name="istmo_bucofaringe" value="<?php echo htmlspecialchars($row['istmo_bucofaringe']); ?>" required>
        </div>

        <div class="form-group">
            <label for="salivales">Glándulas Salivales</label>
            <input type="number" id="salivales" name="salivales" value="<?php echo htmlspecialchars($row['salivales']); ?>" required>
        </div>

        <div class="form-group">
            <label for="comisuras">Comisuras</label>
            <input type="number" id="comisuras" name="comisuras" value="<?php echo htmlspecialchars($row['comisuras']); ?>" required>
        </div>

        <div class="form-group">
            <label for="tercio_medio">Lengua Tercio Medio</label>
            <input type="number" id="tercio_medio" name="tercio_medio" value="<?php echo htmlspecialchars($row['tercio_medio']); ?>" required>
        </div>

        <div class="form-group">
            <label for="borso">Lengua Borso</label>
            <input type="number" id="borso" name="borso" value="<?php echo htmlspecialchars($row['borso']); ?>" required>
        </div>

        <div class="form-group">
            <label for="labio_externo">Labio Externo</label>
            <input type="number" id="labio_externo" name="labio_externo" value="<?php echo htmlspecialchars($row['labio_externo']); ?>" required>
        </div>

        <div class="form-group">
            <label for="carrillos">Carrillos</label>
            <input type="number" id="carrillos" name="carrillos" value="<?php echo htmlspecialchars($row['carrillos']); ?>" required>
        </div>

        <div class="form-group">
            <label for="paladar_duro">Paladar Duro</label>
            <input type="number" id="paladar_duro" name="paladar_duro" value="<?php echo htmlspecialchars($row['paladar_duro']); ?>" required>
        </div>

        <div class="form-group">
            <label for="lengua_bordes">Lengua Bordes</label>
            <input type="number" id="lengua_bordes" name="lengua_bordes" value="<?php echo htmlspecialchars($row['lengua_bordes']); ?>" required>
        </div>

        <div class="form-group">
            <label for="borde_bermellon">Borde Bermellón</label>
            <input type="number" id="borde_bermellon" name="borde_bermellon" value="<?php echo htmlspecialchars($row['borde_bermellon']); ?>" required>
        </div>

        <div class="form-group">
            <label for="fondo_saco">Fondo de Saco</label>
            <input type="number" id="fondo_saco" name="fondo_saco" value="<?php echo htmlspecialchars($row['fondo_saco']); ?>" required>
        </div>

        <div class="form-group">
            <label for="paladar_blando">Paladar Blando</label>
            <input type="number" id="paladar_blando" name="paladar_blando" value="<?php echo htmlspecialchars($row['paladar_blando']); ?>" required>
        </div>

        <div class="form-group">
            <label for="lengua_ventral">Lengua Ventral</label>
            <input type="number" id="lengua_ventral" name="lengua_ventral" value="<?php echo htmlspecialchars($row['lengua_ventral']); ?>" required>
        </div>

        <div class="form-group">
            <label for="piso_boca">Piso de la boca</label>
            <input type="number" id="piso_boca" name="piso_boca" value="<?php echo htmlspecialchars($row['piso_boca']); ?>" required>
        </div>
        <div class="form-group">
            <label for="dientes">Dientes</label>
            <input type="number" id="dientes" name="dientes" value="<?php echo htmlspecialchars($row['dientes']); ?>" required>
        </div>
        <div class="form-group">
            <label for="mucosa_borde_alveolar">Mucosa del Borde Alveolar</label>
            <input type="number" id="mucosa_borde_alveolar" name="mucosa_borde_alveolar" value="<?php echo htmlspecialchars($row['mucosa_borde_alveolar']); ?>" required>
        </div>
        <div class="form-group">
            <label for="encia">Encía</label>
            <input type="number" id="encia" name="encia" value="<?php echo htmlspecialchars($row['encia']); ?>" required>
        </div>


        <div class="form-group">
            <input type="submit" value="Actualizar">
        </div>
    </form>
</div>

</body>
</html>
