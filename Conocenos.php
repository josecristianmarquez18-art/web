<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barra de menú con fondo borroso</title>
    <style>
        /* Reset de márgenes y padding */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Estilos generales para el body */
        body {
            font-family: Arial, sans-serif;
            color: white;
            background-image: url('b603.jpg'); /* Imagen de fondo de toda la página */
            background-size: cover; /* Hace que la imagen cubra toda la página */
            background-position: center; /* Centra la imagen */
            background-attachment: fixed; /* Mantiene la imagen fija al hacer scroll */
            height: 100vh; /* Asegura que el body ocupe toda la altura de la ventana */
        }

        /* Barra de menú */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.7); /* Fondo oscuro con opacidad */
            z-index: 100;
            padding: 15px 0;
        }

        .menu ul {
            display: flex;
            justify-content: center;
            list-style: none;
        }

        .menu li {
            margin: 0 20px;
        }

        .menu a {
            text-decoration: none;
            color: white;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            transition: all 0.3s ease; /* Transición suave para los efectos */
        }

        /* Efecto de contorno azul cielo sutil */
        .menu a:hover {
            color: white; /* Mantiene el texto blanco */
            text-shadow: 0 0 5px rgba(135, 206, 235, 0.8), 0 0 10px rgba(135, 206, 235, 0.8), 0 0 15px rgba(135, 206, 235, 0.8); /* Contorno azul cielo suave */
        }

        /* Efecto de fondo borroso */
        .content {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            position: relative;
            z-index: 1;
            padding: 50px 20px;
        }

        .blurred-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.2); /* Fondo translúcido */
            backdrop-filter: blur(10px); /* Efecto de desenfoque */
            padding: 40px;
            border-radius: 10px;
            width: 80%; /* Ancho del cuadro borroso */
            max-width: 1200px; /* Máximo ancho para evitar que se estire demasiado */
        }

        /* Estilos para el texto */
        .text-container {
            max-width: 50%; /* El texto ocupa la mitad del contenedor */
            color: black;
        }

        .text-container h1 {
            font-size: 36px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .text-container p {
            font-size: 18px;
            line-height: 1.6;
        }

        /* Estilos para la imagen */
        .image-container {
            max-width: 40%; /* La imagen ocupa un 40% del contenedor */
        }

        .image-container img {
            width: 100%;
            border-radius: 10px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <!-- Barra de menú -->
    <header>
        <nav class="menu">
            <ul>
                <li><a href="index.php">Inicio</a></li>
                <li><a href="Conocenos.php">Conocenos</a></li>
                <li><a href="A1/Servicios.php">Servicios</a></li>
                <li class="nav-item">
                        <a href="Agenda.php" class="nav-link ">Agenda</a>
                </li>                
                <li><a href="Login/index.php">ADMIN</a></li>
            </ul>
        </nav>
    </header>

    <!-- Sección de contenido con fondo borroso -->
    <div class="content">
        <div class="blurred-box">
            <!-- Contenedor de texto -->
            <div class="text-container">
            <h1>Conócenos</h1>
                <p>
                    La clínica dental “DentArte”, es una empresa ubicada en la región de Orizaba,
                    ofrece servicios de odontología general.
                </p>
                <p>
                    La empresa trabaja en conjunto con diversos especialistas, especialista en
                    endodoncia, especialista en cirugías dentales y especialista en odontopediatría,
                    siendo el objetivo de la empresa otorga un buen servicio al paciente.
                </p>
            </div>
            <!-- Contenedor de imagen -->
            <div class="image-container">
                <img src="logo.png" alt="Imagen de ejemplo">
            </div>
        </div>
    </div>
</body>
</html>
