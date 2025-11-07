<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>
    <link rel="stylesheet" href="admin.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>


<nav>
        <a href="../index.php">Inicio</a>
        <a href="../Conocenos.php">Conocenos</a>
        <a href="../A1/Servicios.php">Servicios</a>
        <a href="../Agenda.php">Agenda</a>
        <a href="../Login/index.php">Admin</a>
</nav>


<body>
    <div class="wrapper">
        <form id="loginForm">
            <h1>Login</h1>

            <div class="input-box">
                <input type="text" id="username" placeholder="Username" required>
                <i class='bx bxs-user'></i>
            </div>

            <div class="input-box">
                <input type="password" id="password" placeholder="Password" required>
                <i class='bx bxs-lock-alt'></i>
            </div>

            <button type="submit" class="btn">Entrar</button>
            <div class="message" id="message"></div>
        </form>
    </div>

    <script src="script.js"></script>
</body>
</html>
