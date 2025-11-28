<?php
session_start();
require 'conn/db.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
if (!isset($_SESSION['student_id'])) {
    header('Location: index.php');
    exit;
}
$student_id = $_SESSION['student_id'];


$chart_stmt = $pdo->query("
    SELECT c.code, COUNT(r.id) as num_students
    FROM courses c
    LEFT JOIN registrations r ON c.id = r.course_id
    GROUP BY c.id
");
$course_codes = [];
$student_counts = [];
while ($row = $chart_stmt->fetch()) {
    $course_codes[] = $row['code'];
    $student_counts[] = (int)$row['num_students'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        #courseChart {
            max-width: 100%;
            max-height: 320px;
            height: 320px;
            display: block;
            margin: auto;
            background: transparent;
        }
    </style>
</head>
<body class="bg-dark min-vh-100 d-flex flex-column">
<?php include 'header.php';?>
<?php include 'navbar.php'; ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <canvas id="courseChart" width="1000" height="500"></canvas>
        </div>
    </div>
    <hr>
</div>
<?php include 'footer.php';?>
<script>
    var courseCodes = <?php echo json_encode($course_codes); ?>;
    var studentCounts = <?php echo json_encode($student_counts); ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="js/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
