<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();


if (!isset($_SESSION['nome'])){
    $mensaxeErro = 'Debe iniciar sesión.';
    header('Location:login.php');
    exit;
}

$csrf_form = $_POST['csrf']?? '';
$csrf_session = $_SESSION['csrf_preferencias'];

if ($csrf_form === '' ||  $csrf_form !== $csrf_session){
    $_SESSION['mensaxeErro'] = 'Erro de CSRF';
    header('Location:benvida.php');
    exit;
}

//gardar preferencias
$tamano = $_POST['tamano']?? '';
$tempo = (int)$_POST['tempo']?? '';
$cabeceira= $_POST['cabeceira']?? 'h2';

setcookie('tamano',$tamano,time() + 10*60,'/');
setcookie('tempo',$tempo,time() + $tempo,'/' );
setcookie('cabeceira',$cabeceira,time() + 10*60, '/' );

header('Location:benvida.php');



