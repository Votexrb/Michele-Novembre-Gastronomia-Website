<?php

$usuario = 'root'; // nome padrão do mysql xampps
$senha = ''; // sem senha
$database = 'teste'; // banco de dados
$host = 'localhost'; // servidor que roda o banco de dados

$mysqli = new mysqli ($host,$usuario,$senha,$database); //deve estar na ordem

if ($mysqli->connect_error) {
    die("<p>falha ao se conectar</p>" . $mysqli->connect_error);
} else 
    {
    //echo "conexão feita com sucesso";
    $connection = true;
    }

?>