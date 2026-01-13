<?php 

    session_start();

if(! isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenida - CEE</title>
    <link rel="stylesheet" href="css/estilos.css">

</head>
<body>

    <div class="ctn-welcome">

        <img src="images/logo.png" alt="" class="logo-welcome">
        <h1 class="title-welcome">Bienvenido al <b>Colegio Evangelicó Enfraín</b></h1>
        <a href="cerrar-sesion.php" class="close-sesion">Cerrar Sesión</a>

    </div>
    
</body>
</html>