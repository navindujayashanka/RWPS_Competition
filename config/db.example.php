<?php

$host = 'localhost';
$port = 3306;
$database = 'your_database_name';
$username = 'root';
$password = 'your_mysql_password';

$dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
