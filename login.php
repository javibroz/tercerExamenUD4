<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$_SESSION['csrf_login']= bin2hex(random_bytes(32));
$mensaxeErro = $_SESSION['mensaxeErro']?? '';





?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p style="color:red"><?= htmlspecialchars($mensaxeErro) ?>  </p>
 <form action="procesar_login.php" method="post">

    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf_login']?>">

    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" minlength="3">
    <p>
        <button type="submit">Entrar</button>
    </p>
 </form>    


</body>
</html>


