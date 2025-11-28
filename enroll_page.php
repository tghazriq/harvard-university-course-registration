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


$stmt2 = $pdo->prepare("
    SELECT courses.* FROM courses
    INNER JOIN registrations ON courses.id = registrations.course_id
    WHERE registrations.student_id = ?
");
$stmt2->execute([$student_id]);
$my_courses = $stmt2->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enroll in Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-dark min-vh-100 d-flex flex-column">
<?php include 'header.php';?>
<?php include 'navbar.php'; ?>
<div class="container mt-4 flex-grow-1 pb-5">
  <h2 class="mb-4 fw-bold">Enroll in Courses</h2>
  <table class="table table-striped table-dark table-hover table-bordered border-secondary shadow-lg rounded overflow-hidden align-middle">
    <caption class="caption-top text-light fs-6">Please select a course to enroll.</caption>
    <thead class="thead-light">
      <tr>
        <th scope="col" class="px-4">#</th>
        <th scope="col" class="px-4">Course Name</th>
        <th scope="col" class="px-4">Code</th>
        <th scope="col" class="px-4 text-center">Enroll</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($courses as $i => $course): ?>
        <?php
          // Check if already enrolled
          $alreadyEnrolled = false;
          foreach ($my_courses as $my) {
            if ($my['id'] == $course['id']) {
              $alreadyEnrolled = true;
              break;
            }
          }
        ?>
        <tr>
          <th scope="row" class="px-4"><?php echo $i + 1; ?></th>
          <td class="px-4 fw-semibold"><?php echo htmlspecialchars($course['name']); ?></td>
          <td class="px-4 text-uppercase"><?php echo htmlspecialchars($course['code']); ?></td>
          <td class="px-4 text-center">
            <form method="post" action="enroll.php" class="mb-0 d-inline">
              <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
              <button type="submit"
                      class="btn btn-success btn-sm rounded-pill shadow-sm px-4"
                      <?php echo $alreadyEnrolled ? 'disabled' : ''; ?>
                      aria-label="<?php echo $alreadyEnrolled ? 'Already enrolled' : 'Enroll in ' . htmlspecialchars($course['name']); ?>">
                <i class="fas fa-plus me-1"></i> Enroll
              </button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>


<?php include 'footer.php';?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
