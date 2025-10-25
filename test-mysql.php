<?php
// =======================
// Prueba de conexión MySQL privada en Azure
// =======================

$server = "TUNOMBRE.privatelink.mysql.database.azure.com";  // Cambia por el nombre privado de tu servidor
$username = "TU_USUARIO_ADMIN";  // Usuario del servidor MySQL
$password = "TU_CONTRASEÑA";     // Contraseña del servidor MySQL
$database = "mysql";             // Puedes dejarlo como 'mysql' o tu base de datos de prueba

$conexion = mysqli_connect($server, $username, $password, $database);

if (!$conexion) {
    echo "<h2 style='color:red;'>❌ Error al conectar con MySQL:</h2>";
    echo "<pre>" . mysqli_connect_error() . "</pre>";
} else {
    echo "<h2 style='color:green;'>✅ Conectado correctamente a MySQL privado</h2>";
    echo "<p>Servidor: $server</p>";
    echo "<p>Usuario: $username</p>";
    mysqli_close($conexion);
}
?>