<?php

$dbHost = "localhost";
$dbUsername = "motorshop";
$dbPassword = "SUA_SENHA_DO_BANCO";
$dbName = "motorshop";

$connect = new mysqli($dbHost, $dbUsername, $dbPassword, $dbName);

//if ($connect->connect_error) {
//    echo "Falha na conexão: " . $connect->connect_error;
//    exit();
//}
//echo "Conectado!";
