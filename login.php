<?php
// Iniciar sesión
session_start();

// Incluir archivo de conexión a la base de datos
require_once 'includes/db_connect.php';

// Verificar que se haya enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"]);
    $password = trim($_POST["password"]);

    // Consulta SQL para buscar al usuario
    $sql = "SELECT id, usuario, password FROM usuarios_sistema WHERE usuario = ?";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $param_usuario);
        $param_usuario = $usuario;

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);

            // Verificar si el usuario existe
            if (mysqli_stmt_num_rows($stmt) == 1) {
                // Vincular variables de resultado
                mysqli_stmt_bind_result($stmt, $id, $usuario, $hashed_password_db);
                if (mysqli_stmt_fetch($stmt)) {
                    // La verificación de contraseña usa la función SHA2 de MySQL que usamos en el SQL
                    // La contraseña "12345" produce el hash que se compara.
                    // **NOTA DE SEGURIDAD:** Esto es solo para simplificar el ejemplo. 
                    // En producción, DEBES usar password_verify() con un hash generado por password_hash() de PHP.

                    $hashed_input_password = hash('sha256', $password); // Hashing simple para el ejemplo

                    if ($hashed_input_password === $hashed_password_db) {
                        // Contraseña correcta, iniciar sesión
                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["usuario"] = $usuario;

                        // Redirigir al usuario a la página principal
                        header("location: dashboard.php");
                    } else {
                        // Contraseña incorrecta
                        $_SESSION['login_err'] = "Contraseña incorrecta.";
                        header("location: index.php");
                    }
                }
            } else {
                // Usuario no existe
                $_SESSION['login_err'] = "No existe una cuenta con ese nombre de usuario.";
                header("location: index.php");
            }
        } else {
            // Error de ejecución
            $_SESSION['login_err'] = "Error de base de datos.";
            header("location: index.php");
        }
        // Cerrar sentencia
        mysqli_stmt_close($stmt);
    }
}

// Cerrar conexión
mysqli_close($link);
?>