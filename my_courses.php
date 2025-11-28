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
$stmt = $pdo->prepare("
    SELECT courses.* FROM courses
    INNER JOIN registrations ON courses.id = registrations.course_id
    WHERE registrations.student_id = ?
");
$stmt->execute([$student_id]);
$my_courses = $stmt->fetchAll();

?>
<?php include 'header.php';?>
<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Registered Courses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-dark min-vh-100 d-flex flex-column">
<div class="container mt-4 flex-grow-1 pb-5">
  <h2>My Registered Courses</h2>
  <table class="table table-striped table-dark table-bordered border-light">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Course Name</th>
        <th scope="col">Code</th>
        <th scope="col">Drop</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($my_courses)): ?>
        <tr>
          <td colspan="4" class="text-muted text-center">You are not registered in any courses.</td>
        </tr>
      <?php else: ?>
        <?php foreach ($my_courses as $i => $course): ?>
          <tr>
            <th scope="row"><?php echo $i + 1; ?></th>
            <td><?php echo htmlspecialchars($course['name']); ?></td>
            <td><?php echo htmlspecialchars($course['code']); ?></td>
            <td>
              <form method="post" action="drop.php" class="mb-0">
                <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                <button type="submit" class="btn btn-danger btn-sm">Drop</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?php include 'footer.php';?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</body>
</html>
