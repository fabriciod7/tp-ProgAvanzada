<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['autenticado']) || empty($_SESSION['usuario'])) {
    header('Location: ../index.php');
    exit;
}

?>