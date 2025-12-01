<?php
// Configuración de la Base de Datos
define('DB_SERVER', 'sql103.infinityfree.com');
define('DB_USERNAME', 'if0_40571086'); // CAMBIA ESTO
define('DB_PASSWORD', 'to0ffJIDlCd2'); // CAMBIA ESTO
define('DB_NAME', 'if0_40571086_crud_db'); // Asegúrate que coincida con el nombre de tu DB

// Intentar conectar a la base de datos MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Verificar la conexión
if($link === false){
    die("ERROR: No se pudo conectar a la base de datos. " . mysqli_connect_error());
}

// Opcional: Establecer el conjunto de caracteres a UTF-8
mysqli_set_charset($link, "utf8");
?>