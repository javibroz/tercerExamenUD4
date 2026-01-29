<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "comprobar_rexistro.php";
include "nome_visitas.php";
// session_start(); Ya lo hay en el include.


$_SESSION['csrf_preferencias'] = bin2hex(random_bytes(32));
$cabeceira = $_COOKIE['cabeceira']?? 'h2';
$tempo = $_COOKIE['tempo']?? 10;
$tamano = $_COOKIE['tamano']?? '5';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <hr>

    <form action="procesar_preferencias.php" method="post">
    <input type="hidden" name="csrf" value="<?= $_SESSION['csrf_preferencias']?>">

        <p>
            <label for="tamano">Tamaño:</label>
            <input type="number"
                   value = <?=$tamano?>
                   name="tamano"
                    id="tamano"
                    min="5" 
                    max="25">
        </p>

        <p>
            <label for="tempo">Tempo en segundos:</label>
            <input type="text"
                   name="tempo"
                    id="tempo"
                    value="<?= $tempo ?>">
        </p>


        <legend>Escolle tamaño :</legend>

<p>
<label for="h1">Empregar H1</label>
    <input type="checkbox"
           name="cabeceira"
           id="h1"
           value="h1" <?= $cabeceira==='h1' ? 'checked' : '' ?>>
</p>




        <p>
            <button type="submit">Gardar Preferencias</button>
        </p>
        

    </form>

    <p><a href="amosar_datos.php">Amosar Datos</a></p>
    <p><a href="pechar_sesion.php">Sair</a></p>



</body>

</html>