<?php
session_start();

// apaga a sessão e volta para o login
unset($_SESSION['usuario']);
session_destroy();

header('Location: login.php');
exit;