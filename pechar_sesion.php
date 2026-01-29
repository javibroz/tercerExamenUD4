<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include "comprobar_rexistro.php";


unset($_SESSION['nome']);
unset($_SESSION['mensaxeErro']);
setcookie('tempo','',time() - 1, '/');
setcookie('tamano','',time() - 1, '/');
setcookie('fechaHora','',time() - 1, '/');

header('Location:login.php');
exit;