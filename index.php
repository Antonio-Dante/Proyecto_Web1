<?php
session_start();
// Si el usuario ya está logueado, redirigirlo a la página principal
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Mi Sitio Web</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
            background-color: #f5f5f5;
        }
        main {
            flex: 1 0 auto;
        }
        .container-login {
            margin-top: 10vh;
        }
        .card-panel {
            padding: 30px;
        }
    </style>
</head>
<body>
    <main>
        <div class="container container-login">
            <div class="row">
                <div class="col s12 m6 offset-m3">
                    <div class="card-panel z-depth-4">
                        <h4 class="center-align blue-text text-darken-2">Iniciar Sesión</h4>
                        <form action="login.php" method="post">
                            <div class="row">
                                <div class="input-field col s12">
                                    <i class="material-icons prefix">person</i>
                                    <input id="usuario" type="text" name="usuario" required>
                                    <label for="usuario">Usuario</label>
                                </div>
                                <div class="input-field col s12">
                                    <i class="material-icons prefix">lock</i>
                                    <input id="password" type="password" name="password" required>
                                    <label for="password">Contraseña</label>
                                </div>
                            </div>
                            <div class="row center-align">
                                <button class="btn waves-effect waves-light blue darken-2" type="submit" name="action">
                                    Ingresar <i class="material-icons right">send</i>
                                </button>
                                <?php
                                if (isset($_SESSION['login_err'])) {
                                    echo '<p class="red-text center-align" style="margin-top: 15px;">' . $_SESSION['login_err'] . '</p>';
                                    unset($_SESSION['login_err']); // Limpiar el error después de mostrarlo
                                }
                                ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>