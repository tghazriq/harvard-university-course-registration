<?php

// pdo connection    :utk buat connection to db

$host = "localhost";
$dbname = "coursereg_db";
$dbuser = "root";
$dbpass = "";
$dsn = "mysql:host=$host;dbname=$dbname";


//show database error message
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];



try {

    $pdo = new PDO($dsn, $dbuser, $dbpass, $options);
} catch (PDOException $e) {
    exit ('Database connection failed' . $e->getMessage());
}





?>