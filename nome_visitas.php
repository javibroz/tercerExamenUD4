<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start(); 

$nome = $_SESSION['nome']?? '';
$numVisitas = $_SESSION[$nome]?? 0;
$fechaHora = $_COOKIE['fechaHora'] ?? '';

?>

<!DOCTYPE html>


<body>
    <p>Nome do Usuario: <?= htmlspecialchars($nome) ?></p>
    <p>Rexistro número: <?= htmlspecialchars($numVisitas) ?></p>
    <p>Data e hora: <?= htmlspecialchars($fechaHora) ?></p>
</body>
</html>