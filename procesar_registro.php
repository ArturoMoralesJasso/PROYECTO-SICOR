<?php
// Incluir la conexión a la base de datos
require_once 'conexion.php'; 

// 1. Verificar si el formulario fue enviado por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registro.html");
    exit();
}

// 2. Capturar y Sanitizar los datos
$nombre_usuario = $conn->real_escape_string($_POST['nombre_usuario']);
$email = $conn->real_escape_string($_POST['email']);
$password_plana = $_POST['password'];
$password_confirm = $_POST['password_confirm'];

// 3. Validación de Contraseñas
if ($password_plana !== $password_confirm) {
    // Redirigir al registro con un mensaje de error
    header("Location: registro.html?error=pass_mismatch");
    exit();
}

// 4. Comprobaciones de Unicidad
// ----------------------------------------------------------------------------------

// 4A. Verificar si el correo ya existe en la base de datos
$sql_check_email = "SELECT id FROM usuarios WHERE email = '$email'";
$result_check_email = $conn->query($sql_check_email);

if ($result_check_email->num_rows > 0) {

    header("Location: registro.html?error=email_exists");
    exit();
}

// 4B. ¡NUEVA LÓGICA! Verificar si el nombre de usuario ya existe
$sql_check_user = "SELECT id FROM usuarios WHERE nombre_usuario = '$nombre_usuario'";
$result_check_user = $conn->query($sql_check_user);

// ****** LÍNEA AÑADIDA PARA DEBUGGING ******
if ($result_check_user === FALSE) {
    die("Error en la consulta de nombre de usuario: " . $conn->error);
}
// ******************************************

if ($result_check_user->num_rows > 0) {
   
    header("Location: registro.html?error=username_exists");
    exit();
}

// ----------------------------------------------------------------------------------

// 5. Preparar los datos para la inserción
    $password_hash = password_hash($password_plana, PASSWORD_BCRYPT);
    $token = bin2hex(random_bytes(32)); 
    $estado = 0; 
    $fecha_registro = date('Y-m-d H:i:s'); 

// 6. Ejecutar la inserción en la base de datos
    // *** AÑADIR ESTA LÍNEA TEMPORALMENTE ***
    // die("El script llegó hasta la inserción con el usuario: " . $nombre_usuario);
    // **************************************
    
    //¡IMPORTANTE! Incluir nombre_usuario en la lista de columnas y en VALUES
    $sql_insert = "INSERT INTO usuarios (nombre_usuario, email, password, token_activacion, estado, fecha_registro) 
    VALUES ('$nombre_usuario', '$email', '$password_hash', '$token', '$estado', '$fecha_registro')";

if ($conn->query($sql_insert) === TRUE) {
    //// ÉXITO: El registro se guardó.
    // ... (Aquí irá el envío de correo) ...

    // Redirigir a la página de éxito
    header("Location: mensaje_registro_exitoso.html");
    exit();

} else {
// Error en la inserción
// Esto se usa para atrapar errores de conexión o de BD no previstos
die("Error al registrar el usuario: " . $conn->error);
}

$conn->close();
?>