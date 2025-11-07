<?php
// Este es un archivo PHP que gestiona el diseño de la página.
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Servicios</title>

    <!-- Vinculamos el archivo de estilos CSS -->
    <link rel="stylesheet" href="styles.css">

    <style>
        /* Reset básico */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body */
        body {
            font-family: Arial, sans-serif;
            background-color: #121212;
            color: white;
        }

        /* Menú de navegación */
        nav {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 10px;
            text-align: center;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-size: 1.2rem;
            text-transform: uppercase;
        }

        nav a:hover {
            color: #ff6347;
        }

        /* Header */
        header {
            background-image: url('DALLE2024.png');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 20px;
        }

        header h1 {
            font-size: 4rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }

        /* Sección de imágenes y texto debajo del header */
        .image-section {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            padding: 30px;
            background-color: #1a1a1a;
        }

        .image-box {
            width: 30%;
            margin: 10px;
            text-align: center;
            background-color: #333;
            padding: 15px;
            border-radius: 8px;
        }

        .image-box img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .image-box h2 {
            margin-top: 10px;
            font-size: 1.5rem;
            color: #ff6347;
        }

        .image-box p {
            font-size: 1.1rem;
            color: #f1f1f1;
        }

        /* Footer */
        .footer {
            background-color: #333;
            text-align: center;
            padding: 20px;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Menú de Navegación -->
    <nav>
        <a href="../index.php">Inicio</a>
        <a href="../Conocenos.php">Conocenos</a>
        <a href="../A1/Servicios.php">Servicios</a>
        <a href="../Agenda.php">Agenda</a>
        <a href="../Login/index.php">Admin</a>
    </nav>

    <!-- Header -->
    <header>
        <h1>Servicios</h1>
    </header>

    <!-- Sección de imágenes y texto -->
    <div class="image-section">
        <div class="image-box">
            <img src="Serv/S1.jpg" alt="Conciertos">
            <h2>Valoraciones</h2>
            <p>
            Consulta para analizar el estado de salud bucal en el que se
            encuentra el paciente.
            </p>
        </div>

        <div class="image-box">
            <img src="Serv/S2.jpg" alt="Noticias">
            <h2>Limpieza dental</h2>
            <p>Eliminación de placa y sarro.</p>
        </div>

        <div class="image-box">
            <img src="Serv/S3.jpg" alt="Bandas">
            <h2>Tratamientos de caries</h2>
            <p>Resinas o rellenos dentales para reparar dientes dañados por caries.</p>
        </div>
    </div>


    <div class="image-section">
        <div class="image-box">
            <img src="Serv/S4.jpg" alt="Conciertos">
            <h2>Tratamientos para enfermedades periodontales</h2>
            <p>Extracciones de dientes dañados.</p>
        </div>

        <div class="image-box">
            <img src="Serv/S5.jpg" alt="Noticias">
            <h2>Reconstrucciones dentales estéticas</h2>
            <p>Reconstrucciones dentales estéticas.</p>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; 2024 DentArte. Todos los derechos reservados.</p>
    </div>

</body>
</html>
