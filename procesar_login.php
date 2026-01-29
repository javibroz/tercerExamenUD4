<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$csrf_form = $_POST['csrf']?? '';
$csrf_session = $_SESSION['csrf_login']?? '';

if ($csrf_form === '' || $csrf_form !== $csrf_session){
    $_SESSION['mensaxeErro']= 'Error de CSFR desde procesar_login.php';
    header('Location:login.php');
    exit;
}

$nome = $_POST['nome']?? '';

if ($nome === '' || mb_strlen($nome) < 3){
    $_SESSION['mensaxeErro'] = 'O nome é obrigatorio e debe ter 3 caracteres polo menos.';
    header('Location:login.php');
    exit;
}

//login correcto
$_SESSION['nome'] = $nome;

if(isset($_SESSION[$nome])){
    $contador = $_SESSION[$nome];
    $contador++;
    $_SESSION[$nome] = $contador;
}
else{
    $_SESSION[$nome] = 1;
}
setcookie('numVisitas', $contador,time() + 24*3600,'/');
$fechaHora = date('d/m/Y H:i:s'); 
setcookie('fechaHora', $fechaHora, time() + 24*3600,'/');


header('Location:benvida.php');
exit;
