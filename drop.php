<?php
session_start();
require 'conn/db.php';

if (!isset($_SESSION['student_id']) || !isset($_POST['course_id'])) {
    header('Location: dashboard.php');
    exit;
}
$student_id = $_SESSION['student_id'];
$course_id = $_POST['course_id'];

$stmt = $pdo->prepare("DELETE FROM registrations WHERE student_id = ? AND course_id = ?");
$stmt->execute([$student_id, $course_id]);

header('Location: my_courses.php');
exit;
