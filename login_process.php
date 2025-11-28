<?php
session_start();
require 'conn/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $matric = trim($_POST['matric'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Check for blanks
    if ($matric == '' || $password == '') {
        $error = 'Please enter both matric number and password.';
        header("Location: index.php?error=" . urlencode($error));
        exit;
    } else {

        $stmt = $pdo->prepare("SELECT * FROM students WHERE matric = ?");
        $stmt->execute([$matric]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student['password'])) {
            $_SESSION['student_id'] = $student['id'];
            $_SESSION['matric'] = $student['matric'];
            $_SESSION['name'] = $student['name'];
            // redirect to main_menu
            header('Location: main_menu.php');
            exit;
        } else {
            $error = 'Invalid matric number or password.';
            header("Location: index.php?error=" . urlencode($error));
            exit;
        }
    }
} else {
    header('Location: main_menu.php');
    exit;
}
?>
