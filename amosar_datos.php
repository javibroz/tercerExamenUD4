<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "comprobar_rexistro.php";
include "nome_visitas.php";




$cabeceira = $_COOKIE['cabeceira']?? 'h2';
$tamano = $_COOKIE['tamano']?? 5;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        p{
            font-size:<?= $tamano?>px;
        }
    </style>
</head>

<body>
<<?=$cabeceira?>> Título de parrafo</<?=$cabeceira?>>
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Aliquam 
    lendus eaque deserunt consequuntur non rerum ducimus unde 
    voluptates. Hic saepe similique unde est voluptatum quidem? 
    Itaque laborum nihil impedit optio?</p>
    <p>locale_get_regionloren Lorem ipsum dolor sit amet consectetur 
        adipisicing elit. Excepturi harum voluptates corporis similique
         impedit ipsam, id sapiente nam possimus soluta eum molestias cum 
         consectetur, 
        inventore vero. Aut pariatur eligendi laborum?</p>
        <p><a href="benvida.php">Volver</a></p>
        <p><a href="login.php">Sair</a></p>
</body>

</html>