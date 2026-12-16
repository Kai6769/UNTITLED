<?php

$servername = "localhost";
$username = "UNTITLED";
$password = "uhmannen_";
$database = "UNTITLED";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $conn = new PDO(
        "mysql:host=$servername;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        $options
    );
} catch (PDOException $e) {
    exit("Er kon geen verbinding met de database worden gemaakt.");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>