<?php
require 'conn/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $matric = trim($_POST['matric'] ?? '');
    $class = trim($_POST['class'] ?? '');        
    $password = trim($_POST['password'] ?? '');


    if ($name == '' || $matric == '' || $password == '') {
        $error = 'All fields are required';
        header("Location: register.php?error=" . urlencode($error));
        exit;
    }

   
    $stmt = $pdo->prepare("SELECT id FROM students WHERE matric = ?");
    $stmt->execute([$matric]);
    if ($stmt->fetch()) {
        $error = 'Matric number already exists';
        header("Location: register.php?error=" . urlencode($error));
        exit;
    }

    
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  
    $stmt = $pdo->prepare("INSERT INTO students (name, matric, class, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $matric, $class, $hashed_password]);

 
    header("Location: success.php"); 
    exit;
} else {
    header('Location: register.php');
    exit;
}
?>
