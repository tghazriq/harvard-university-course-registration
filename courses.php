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

$stmt = $pdo->query("SELECT * FROM courses");
$courses = $stmt->fetchAll();
?>
<?php include 'header.php';?>
<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Courses</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="min-vh-100 d-flex flex-column">
<div class="container mt-4">
  <h2>Available Courses</h2>
  <div class="row row-cols-1 row-cols-md-2 g-4 pb-5">
    <?php

      $course_cards = array_slice($courses, 0, 7);
    ?>
    <?php if (empty($course_cards)): ?>
      <div class="col">
        <div class="card">
          <img src="css/images/no-courses.png" class="card-img-top" alt="No courses">
          <div class="card-body">
            <h5 class="card-title text-muted">No Courses</h5>
            <p class="card-text text-muted">There are no courses available.</p>
          </div>
        </div>
      </div>
    <?php else: ?>
      <?php foreach ($course_cards as $course): ?>
        <div class="col">
          <div class="card h-100">
            <?php
                $images = [
                    'LCC501' => 'lcc501.jpg',
                    'TAC501' => 'tac501.jpg',
                    'IMS560' => 'ims560.jpg',
                    'IMS564' => 'ims564.jpg',
                    'IMS565' => 'ims565.jpg',
                    'IMS566' => 'ims566.jpg',
                    'ICM572' => 'icm572.jpg'
                ];
                ?>
                <img src="css/images/<?php echo isset($images[$course['code']]) ? $images[$course['code']] : 'course-placeholder.jpg'; ?>"
                  class="card-img-top" style="height: 200px;px; object-fit:cover; object-position: center;" 
                  alt="<?php echo htmlspecialchars($course['name']); ?>">
            <div class="card-body">
              <h5 class="card-title"><?php echo htmlspecialchars($course['name']); ?></h5>
              <h6 class="card-subtitle mb-2 text-muted">(<?php echo htmlspecialchars($course['code']); ?>)</h6>
              <p class="card-text"><?php echo htmlspecialchars($course['description']); ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php';?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
