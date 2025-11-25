<?php
session_start();
$_SESSION = []; // Limpa todas as variáveis da sessão

if (!isset($_SESSION['usuario_id'])) {
    session_destroy();
header('Location: ../../index.php');
exit;
}



?>
