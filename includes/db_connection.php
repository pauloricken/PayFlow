<?php
$host = "localhost";
$port = "5432";
$dbname = "payflow_db";
$user = "postgres"; 
$password = "admin";     

$conn_string = "host={$host} port={$port} dbname={$dbname} user={$user} password={$password}";
$conn = pg_connect($conn_string);

if (!$conn) {
    die("Conexão falhou: " . pg_last_error());
}
?>
