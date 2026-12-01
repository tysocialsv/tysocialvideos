
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TYSOCIAL VIDEOS</title>
<style>
* {
    box-sizing: border-box;
}
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f5fb;
    color: #172b4d;
}
header {
    background: #0756b5;
    color: white;
    padding: 22px;
    text-align: center;
}
header h1 {
    margin: 0;
    font-size: 30px;
}
main {
    max-width: 900px;
    margin: 55px auto;
    padding: 20px;
    text-align: center;
}
h2 {
    color: #0756b5;
    font-size: 30px;
}
p {
    color: #53657e;
    font-size: 17px;
    line-height: 1.6;
}
.botones {
    margin-top: 30px;
}
a {
    display: inline-block;
    text-decoration: none;
    padding: 15px 28px;
    margin: 8px;
    border-radius: 8px;
    font-weight: bold;
}
.registro {
    background: #0756b5;
    color: white;
}
.login {
    background: white;
    color: #0756b5;
    border: 2px solid #0756b5;
}
footer {
    text-align: center;
    padding: 25px;
    color: #64748b;
}
</style>
</head>
<body>

<header>
    <h1>TYSOCIAL VIDEOS</h1>
</header>

<main>
    <h2>Bienvenido a TYSOCIAL VIDEOS</h2>

    <p>
        Descubre videos, comparte tus momentos,
        crea tu canal y conecta con personas.
    </p>

    <div class="botones">
        <a class="registro" href="registro.php">
            Crear cuenta
        </a>

        <a class="login" href="login.php">
            Iniciar sesión
        </a>
    </div>
</main>

<footer>
    TYSOCIAL VIDEOS &copy; 2026
</footer>

</body>
</html>
