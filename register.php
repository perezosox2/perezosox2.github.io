<?php 

    include 'code-register.php'


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - CEE</title>
    <link rel="stylesheet" href="css/estilos.css">

</head>
<body>

    <div class="container-all">

        <div class="ctn-form">
            <img src="images/logo.png" alt="" class="logo">
            <h1 class="title">Registrarse</h1>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

                <label for="">Nombre Completo</label>
                <input type="text" name="username">
                <span class="msg-error"><?php echo $username_err; ?></span>
                <label for="">Email</label>
                <input type="text" name="email">
                <span class="msg-error"> <?php echo $email_err; ?></span>
                <label for="">Contraseña</label>
                <input type="password" name="password">
                <span class="msg-error"><?php echo $passowrd_err; ?></span>

                <input type="submit" value="Registrarse">

            </form>

            <span class="text-footer">¿Ya te has registrado?
                <a href="index.php">Iniciar Sesión</a>
            </span>
        </div>

        <div class="ctn-text">
            <div class="capa"></div>
            <h1 class="title-description">Colegio Evangélico Efraín</h1>
            <p class="text-description">El Colegio Evangélico Efraín es una institución educativa comprometida con la formación integral de sus estudiantes, combinando la excelencia académica con principios y valores cristianos. Su enfoque promueve el desarrollo intelectual, moral y espiritual, preparando a los alumnos para enfrentar los desafíos de la sociedad con responsabilidad, fe y liderazgo.</p>
        </div>
    </div>
    
</body>
</html>