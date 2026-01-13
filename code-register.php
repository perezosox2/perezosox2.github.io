<?php 
    // Inluir archivo de conexón a la base de datos
    require_once "conexion.php";

    // Definir variable e inicializar con valores vacio
    $username = $email = $password = "";
    $username_err = $email_err = $passowrd_err = "";
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){

        // VALIDANDO INPUT DE NOMBRE DE COMPLETO
        if(empty(trim($_POST["username"]))){
            $username_err = "Por favor ingrese su nombre completo";
        }else{
            // Prepara una declaración de selección
            $sql = "SELECT id FROM usuarios WHERE user = ?";

            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "s", $param_username);

                $param_username = trim($_POST["username"]);

                if(mysqli_stmt_execute($stmt));
                    mysqli_stmt_store_result($stmt);

                    if(mysqli_stmt_num_rows($stmt) == 1){
                        $username_err = "Este nombre ya está en uso";
                    }else{
                        $username = trim($_POST["username"]);
                    }
            }else{
                echo "Ups! Algo salió mal, inténtanlo mas tarde";
            
            }
        }


        // VALIDANDO INPUT DE NOMBRE DE EMAIL
        if(empty(trim($_POST["email"]))){
            $email_err = "Por favor ingrese un correo";
        }else{
            // Prepara una declaración de selección
            $sql = "SELECT id FROM usuarios WHERE email = ?";

            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "s", $param_email);

                $param_email = trim($_POST["email"]);

                if(mysqli_stmt_execute($stmt));
                    mysqli_stmt_store_result($stmt);

                    if(mysqli_stmt_num_rows($stmt) == 1){
                        $email_err = "Este correo ya está en uso";
                    }else{
                        $email = trim($_POST["email"]);
                    }
            }else{
                echo "Ups! Algo salió mal, inténtanlo mas tarde";
            
            }
        }

        //VALIDANDO CONTRASEÑA
        if(empty(trim($_POST["password"]))){
            $passowrd_err = "Por favor ingrese una contraseña";
        }elseif(strlen(trim($_POST["password"])) < 10){
            $passowrd_err = "La contraseña debe de tener al menos 8 caracteres";
        } else{
            $password = trim($_POST["password"]);
        }

        // COMPROBANDO LOS ERRORES DE ENTRADA ANTES DE INSERTAR LOS DATOS EN LA BASE DE DATOS
        if(empty($username_err) && empty($email_err) && empty($passowrd_err)){

            $sql = "INSERT INTO usuarios (user, email, password) VALUE (?, ?, ?)";

            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_password);

                // ESTABLECIENDO PARAMETROS
                $param_username = $username;
                $param_email = $email;
                $param_password = password_hash($password, PASSWORD_DEFAULT); // ENCRIPTANDO CONTRASEÑA


                if(mysqli_stmt_execute($stmt)){
                    header("location: index.php");
                }else{
                    echo "Algo salió mal, inténtalo después";
                }
            }
        }

        mysqli_close($link);

    }

?>