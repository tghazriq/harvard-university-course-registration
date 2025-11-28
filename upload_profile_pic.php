<?php
session_start();
require 'conn/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $student_id = $_POST['student_id'];
    $file = $_FILES['profile_pic'];
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if ($file['error'] === UPLOAD_ERR_OK && in_array($file['type'], $allowed)) {

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $new_name = 'student_' . $student_id . '_' . time() . '.' . $ext;
        $dest = 'css/images/profiles/' . $new_name;


        if (!is_dir('css/images/profiles')) {
            mkdir('css/images/profiles', 0755, true);
        }

        // Move file
        if (move_uploaded_file($file['tmp_name'], $dest)) {
            // Save filename to student record
            $stmt = $pdo->prepare("UPDATE students SET profile_pic = ? WHERE id = ?");
            $stmt->execute([$new_name, $student_id]);
            header("Location: profile.php");
            exit;
        }
    }

    header("Location: profile.php?error=upload_failed");
    exit;
}
?>
