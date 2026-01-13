<?php 

    require "code-login.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CEE</title>
    <link rel="stylesheet" href="css/estilos.css">

</head>
<body>

    <div class="container-all">

        <div class="ctn-form">
            <img src="images/logo.png" alt="" class="logo">
            <h1 class="title">Iniciar Sesión</h1>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">

                <label for="">Email</label>
                <input type="text" name="email">
                <span class="msg-error"><?php echo $email_err; ?></span>
                <label for="">Contraseña</label>
                <input type="password" name="password">
                <span class="msg-error"><?php echo $password_err; ?></span>

                <input type="submit" value="Iniciar">

            </form>

            <span class="text-footer">¿Aún no te has registrado?
                <a href="register.php">Registrate</a>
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