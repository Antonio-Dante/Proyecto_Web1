<?php
// Iniciar sesión
session_start();

// Verificar si el usuario NO está logueado, si no lo está, redirigir al login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: index.php");
    exit;
}

// Incluir archivo de conexión a la base de datos
require_once 'includes/db_connect.php';

// Lógica para obtener todos los usuarios del CRUD
$usuarios = [];
$sql = "SELECT id, nombre, correo, telefono FROM usuarios_crud ORDER BY id DESC";

if ($result = mysqli_query($link, $sql)) {
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $usuarios[] = $row;
        }
    }
    mysqli_free_result($result);
} else {
    // Manejo de error de consulta
    $error_db = "ERROR: No se pudo ejecutar la consulta: $sql. " . mysqli_error($link);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard CRUD</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        body { background-color: #f5f5f5; }
        .container { margin-top: 20px; }
        .table-responsive { overflow-x: auto; }
        .btn-action { margin-right: 5px; }
    </style>
</head>
<body>
    <nav class="blue darken-2">
        <div class="nav-wrapper container">
            <a href="#!" class="brand-logo">Gestión de Usuarios</a>
            <ul id="nav-mobile" class="right hide-on-med-and-down">
                <li><a href="#"><i class="material-icons left">account_circle</i>Hola, <?php echo htmlspecialchars($_SESSION["usuario"]); ?></a></li>
                <li><a href="logout.php"><i class="material-icons left">exit_to_app</i>Cerrar Sesión</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h4 class="center-align">Tabla de Usuarios CRUD</h4>
        
        <?php if (isset($error_db)): ?>
            <div class="card-panel red lighten-4 red-text text-darken-4"><?php echo $error_db; ?></div>
        <?php endif; ?>

        <a class="waves-effect waves-light btn modal-trigger blue darken-3" href="#modal-agregar">
            <i class="material-icons left">person_add</i>Agregar Nuevo Usuario
        </a>
        <br><br>

        <div class="card z-depth-3">
            <div class="card-content table-responsive">
                <table class="highlight centered responsive-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($usuarios)): ?>
                            <tr><td colspan="5" class="center-align">No hay usuarios registrados.</td></tr>
                        <?php else: ?>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr id="row-<?php echo $usuario['id']; ?>">
                                    <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                                    <td class="field-nombre" data-original="<?php echo htmlspecialchars($usuario['nombre']); ?>"><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                    <td class="field-correo" data-original="<?php echo htmlspecialchars($usuario['correo']); ?>"><?php echo htmlspecialchars($usuario['correo']); ?></td>
                                    <td class="field-telefono" data-original="<?php echo htmlspecialchars($usuario['telefono']); ?>"><?php echo htmlspecialchars($usuario['telefono']); ?></td>
                                    <td>
                                        <button class="btn-floating waves-effect waves-light amber darken-3 btn-action btn-editar" 
                                                data-id="<?php echo $usuario['id']; ?>" 
                                                data-nombre="<?php echo htmlspecialchars($usuario['nombre']); ?>" 
                                                data-correo="<?php echo htmlspecialchars($usuario['correo']); ?>" 
                                                data-telefono="<?php echo htmlspecialchars($usuario['telefono']); ?>" 
                                                title="Editar">
                                            <i class="material-icons">edit</i>
                                        </button>
                                        <button class="btn-floating waves-effect waves-light green btn-action btn-guardar" data-id="<?php echo $usuario['id']; ?>" style="display: none;" title="Guardar">
                                            <i class="material-icons">save</i>
                                        </button>
                                        <button class="btn-floating waves-effect waves-light red btn-action btn-cancelar" data-id="<?php echo $usuario['id']; ?>" style="display: none;" title="Cancelar">
                                            <i class="material-icons">cancel</i>
                                        </button>
                                        <button class="btn-floating waves-effect waves-light red darken-4 btn-action btn-eliminar" data-id="<?php echo $usuario['id']; ?>" title="Eliminar">
                                            <i class="material-icons">delete</i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="modal-agregar" class="modal">
            <div class="modal-content">
                <h4>Agregar Nuevo Usuario</h4>
                <form id="form-agregar">
                    <div class="row">
                        <div class="input-field col s12">
                            <input id="new-nombre" type="text" name="nombre" required>
                            <label for="new-nombre">Nombre</label>
                        </div>
                        <div class="input-field col s12">
                            <input id="new-correo" type="email" name="correo" required>
                            <label for="new-correo">Correo Electrónico</label>
                        </div>
                        <div class="input-field col s12">
                            <input id="new-telefono" type="text" name="telefono">
                            <label for="new-telefono">Número de Teléfono</label>
                        </div>
                    </div>
                </form>
                <div id="agregar-mensaje" class="center-align"></div>
            </div>
            <div class="modal-footer">
                <a href="#!" class="modal-close waves-effect waves-green btn-flat">Cancelar</a>
                <button class="btn waves-effect waves-light blue darken-2" id="btn-submit-agregar">
                    Guardar <i class="material-icons right">save</i>
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <script>
        $(document).ready(function(){
            // Inicializar Modals
            $('.modal').modal();

            // --- FUNCIÓN DE AGREGAR (C) ---
            $('#btn-submit-agregar').on('click', function(e) {
                e.preventDefault();
                let form = $('#form-agregar');
                let nombre = $('#new-nombre').val();
                let correo = $('#new-correo').val();
                let telefono = $('#new-telefono').val();
                
                // Validación básica
                if (!nombre || !correo) {
                    $('#agregar-mensaje').html('<p class="red-text">Los campos Nombre y Correo son obligatorios.</p>');
                    return;
                }

                $.ajax({
                    type: "POST",
                    url: "crud.php",
                    data: { action: 'create', nombre: nombre, correo: correo, telefono: telefono },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('#agregar-mensaje').html('<p class="green-text">¡Usuario agregado con éxito!</p>');
                            setTimeout(function() {
                                M.Modal.getInstance($('#modal-agregar')).close();
                                location.reload(); // Recargar la página para ver el nuevo usuario
                            }, 1000);
                        } else {
                            $('#agregar-mensaje').html('<p class="red-text">' + (response.message || 'Error al agregar usuario.') + '</p>');
                        }
                    },
                    error: function() {
                        $('#agregar-mensaje').html('<p class="red-text">Error de conexión con el servidor.</p>');
                    }
                });
            });

            // --- FUNCIÓN DE EDITAR (U) - Habilitar edición en línea ---
            $(document).on('click', '.btn-editar', function() {
                const id = $(this).data('id');
                const row = $(`#row-${id}`);

                // Ocultar botones de acción y mostrar Guardar/Cancelar
                row.find('.btn-editar, .btn-eliminar').hide();
                row.find('.btn-guardar, .btn-cancelar').show();

                // Reemplazar texto por campos de entrada
                row.find('.field-nombre, .field-correo, .field-telefono').each(function() {
                    const field = $(this);
                    const currentValue = field.text();
                    const className = field.attr('class').split(' ')[0].replace('field-', ''); // nombre, correo, telefono
                    
                    // Guardar el valor original en el data-original
                    field.data('original', currentValue); 

                    // Crear y reemplazar el input
                    const input = `<input type="text" class="input-${className}" data-field="${className}" value="${currentValue}" style="margin: 0;">`;
                    field.html(input);
                });
            });

            // --- FUNCIÓN DE CANCELAR EDICIÓN (U) ---
            $(document).on('click', '.btn-cancelar', function() {
                const id = $(this).data('id');
                const row = $(`#row-${id}`);

                // Restaurar botones de acción y ocultar Guardar/Cancelar
                row.find('.btn-editar, .btn-eliminar').show();
                row.find('.btn-guardar, .btn-cancelar').hide();

                // Reemplazar campos de entrada por texto original
                row.find('.field-nombre, .field-correo, .field-telefono').each(function() {
                    const field = $(this);
                    const originalValue = field.data('original');
                    field.text(originalValue);
                });
            });

            // --- FUNCIÓN DE GUARDAR EDICIÓN (U) ---
            $(document).on('click', '.btn-guardar', function() {
                const id = $(this).data('id');
                const row = $(`#row-${id}`);
                const nombre = row.find('.input-nombre').val();
                const correo = row.find('.input-correo').val();
                const telefono = row.find('.input-telefono').val();

                if (!nombre || !correo) {
                    M.toast({html: 'Nombre y Correo no pueden estar vacíos', classes: 'red darken-3'});
                    return;
                }

                $.ajax({
                    type: "POST",
                    url: "crud.php",
                    data: { 
                        action: 'update', 
                        id: id, 
                        nombre: nombre, 
                        correo: correo, 
                        telefono: telefono 
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            M.toast({html: 'Usuario actualizado con éxito', classes: 'green darken-3'});
                            // Quitar inputs y mostrar valores actualizados
                            row.find('.field-nombre').text(nombre).data('original', nombre);
                            row.find('.field-correo').text(correo).data('original', correo);
                            row.find('.field-telefono').text(telefono).data('original', telefono);
                            
                            // Restaurar botones
                            row.find('.btn-editar, .btn-eliminar').show();
                            row.find('.btn-guardar, .btn-cancelar').hide();
                        } else {
                            M.toast({html: response.message || 'Error al actualizar usuario.', classes: 'red darken-3'});
                        }
                    },
                    error: function() {
                        M.toast({html: 'Error de conexión con el servidor.', classes: 'red darken-3'});
                    }
                });
            });

            // --- FUNCIÓN DE ELIMINAR (D) ---
            $(document).on('click', '.btn-eliminar', function() {
                const id = $(this).data('id');
                
                if (confirm('¿Estás seguro de que quieres eliminar este usuario?')) {
                    $.ajax({
                        type: "POST",
                        url: "crud.php",
                        data: { action: 'delete', id: id },
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                M.toast({html: 'Usuario eliminado con éxito', classes: 'green darken-3'});
                                // Eliminar la fila de la tabla
                                $(`#row-${id}`).fadeOut(400, function() {
                                    $(this).remove();
                                });
                            } else {
                                M.toast({html: response.message || 'Error al eliminar usuario.', classes: 'red darken-3'});
                            }
                        },
                        error: function() {
                            M.toast({html: 'Error de conexión con el servidor.', classes: 'red darken-3'});
                        }
                    });
                }
            });

        });
    </script>
</body>
</html>