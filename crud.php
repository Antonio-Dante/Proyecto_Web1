<?php
session_start();

// Asegurarse de que el usuario esté logueado
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    http_response_code(403); // Prohibido
    echo json_encode(["success" => false, "message" => "Acceso no autorizado."]);
    exit;
}

// Incluir archivo de conexión a la base de datos
require_once 'includes/db_connect.php';

// Establecer cabeceras para respuesta JSON
header('Content-Type: application/json');

// Verificar el tipo de acción
if (!isset($_POST['action'])) {
    echo json_encode(["success" => false, "message" => "Acción no especificada."]);
    exit;
}

$action = $_POST['action'];

switch ($action) {
    case 'create':
        // --- CREAR (C) ---
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        
        if (empty($nombre) || empty($correo)) {
            echo json_encode(["success" => false, "message" => "Nombre y Correo son obligatorios."]);
            exit;
        }

        $sql = "INSERT INTO usuarios_crud (nombre, correo, telefono) VALUES (?, ?, ?)";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sss", $nombre, $correo, $telefono);
            if (mysqli_stmt_execute($stmt)) {
                echo json_encode(["success" => true, "message" => "Usuario creado con éxito.", "id" => mysqli_insert_id($link)]);
            } else {
                // Error de MySQL, puede ser por correo duplicado
                $error_msg = (mysqli_errno($link) == 1062) ? "El correo ya está registrado." : "Error al crear usuario.";
                echo json_encode(["success" => false, "message" => $error_msg]);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(["success" => false, "message" => "Error de preparación de consulta."]);
        }
        break;

    case 'update':
        // --- ACTUALIZAR (U) ---
        $id = intval($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($id <= 0 || empty($nombre) || empty($correo)) {
            echo json_encode(["success" => false, "message" => "Datos incompletos para la actualización."]);
            exit;
        }

        $sql = "UPDATE usuarios_crud SET nombre = ?, correo = ?, telefono = ? WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sssi", $nombre, $correo, $telefono, $id);
            if (mysqli_stmt_execute($stmt)) {
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    echo json_encode(["success" => true, "message" => "Usuario actualizado con éxito."]);
                } else {
                    echo json_encode(["success" => false, "message" => "No se realizó ningún cambio o ID no encontrado."]);
                }
            } else {
                 // Error de MySQL, puede ser por correo duplicado
                $error_msg = (mysqli_errno($link) == 1062) ? "El correo ya está registrado." : "Error al actualizar usuario.";
                echo json_encode(["success" => false, "message" => $error_msg]);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(["success" => false, "message" => "Error de preparación de consulta."]);
        }
        break;

    case 'delete':
        // --- ELIMINAR (D) ---
        $id = intval($_POST['id'] ?? 0);

        if ($id <= 0) {
            echo json_encode(["success" => false, "message" => "ID de usuario no válido."]);
            exit;
        }

        $sql = "DELETE FROM usuarios_crud WHERE id = ?";
        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    echo json_encode(["success" => true, "message" => "Usuario eliminado con éxito."]);
                } else {
                    echo json_encode(["success" => false, "message" => "ID de usuario no encontrado."]);
                }
            } else {
                echo json_encode(["success" => false, "message" => "Error al eliminar usuario."]);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(["success" => false, "message" => "Error de preparación de consulta."]);
        }
        break;

    default:
        echo json_encode(["success" => false, "message" => "Acción no válida."]);
        break;
}

// Cerrar conexión
mysqli_close($link);
?>