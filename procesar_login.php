<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$csrf_form = $_POST['csrf']?? '';
$csrf_session = $_SESSION['csrf_login']?? '';

if ($csrf_form === '' || $csrf_form !== $csrf_session){
    header('Location:login.php');
    exit;
}

$nome = $_POST['nome']?? '';

if ($nome === '' || mb_strlen($nome < 3)){
    $_SESSION['mensaxeErro'] = 'O nome é obrigatorio e debe ter 3 caracteres polo menos.';
    header('Location:login.php');
    exit;
}

//login correcto

if(isset($_SESSION[$nome])){
    $contador = $_SESSION[$nome];
    $contador++;
    $_SESSION[$nome] = $contador;
}
else{
    $_SESSION[$nome] = 1;
}


/*
$encontrado = false;
if ($_SESSION['usuarios']!=null){
    foreach($_SESSION['usuarios'] as $key => $usuario){
        if($usuario['nome']==$nome){
            $contador = $usuario['num_veces'];
            $contador++;


            $_SESSION['usuarios'][$key]['num_veces'] = $contador;
  
            $encontrado = true;
            break;
        }
    }
}

if(!$encontrado){
    $_SESSION['usuarios'][] = ['nome' => $nome, 'num_veces' => 0];
}
*/
var_dump($_SESSION);
die('fia');
$contador = 0;

