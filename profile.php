<?php
session_start();
require 'conn/db.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: index.php');
    exit;
}

$student_id = $_SESSION['student_id'];
$stmt = $pdo->prepare("SELECT id, name, matric, class, created_date, profile_pic FROM students WHERE id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt2 = $pdo->prepare("
    SELECT courses.* FROM courses
    INNER JOIN registrations ON courses.id = registrations.course_id
    WHERE registrations.student_id = ?
");
$stmt2->execute([$student_id]);
$my_courses = $stmt2->fetchAll();

$profile_img = !empty($student['profile_pic'])
    ? "css/images/profiles/" . htmlspecialchars($student['profile_pic'])
    : "css/images/avatar-placeholder.png";
?>
<?php include 'header.php';?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-profile">

<section class="vh-100">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
  <div class="col-12 col-md-10 col-lg-8 mb-4 mb-lg-0">
    <div class="card mb-3" style="border-radius: .5rem;">
          <div class="row g-0">
            <div class="col-md-4 gradient-custom text-center text-white"
              style="border-top-left-radius: .5rem; border-bottom-left-radius: .5rem; background-color: #5e1c1cff;">
              <img src="<?php echo htmlspecialchars($profile_img); ?>"
                alt="Avatar"
                class="img-fluid my-3"
                style="width: 80px; border-radius: 50%;" />
              <h5><?php echo htmlspecialchars($student['name']); ?></h5>
              <p>Student</p>
              <i class="far fa-id-card mb-4"></i>
      
                    <form action="upload_profile_pic.php" method="post" enctype="multipart/form-data" class="mb-3">
                    <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student['id']); ?>">
                    <!-- Hidden file input -->
                    <input type="file" name="profile_pic" id="profilePicInput" accept="image/*" style="display: none;" onchange="document.getElementById('uploadFileName').innerText = this.files[0] ? this.files[0].name : 'No file chosen';">
                    <button type="button" class="btn btn-outline-light btn-sm" onclick="document.getElementById('profilePicInput').click();">
                      Choose Picture
                    </button>
                <button type="submit" class="btn btn-outline-light btn-sm">Upload Picture</button>
              </form>
            </div>
            <div class="col-md-8">
              <div class="card-body p-4">
                <h6>Information</h6>
                <hr class="mt-0 mb-4">
                <div class="row pt-1">
                  <div class="col-6 mb-3">
                    <h6>Matric Number</h6>
                    <p class="text-muted"><?php echo htmlspecialchars($student['matric']); ?></p>
                  </div>
                  <div class="col-6 mb-3">
                    <h6>Class</h6>
                    <p class="text-muted"><?php echo htmlspecialchars($student['class']); ?></p>
                  </div>
                </div>
                <div class="row pt-1">
                  <div class="col-12 mb-3">
                    <h6>Member Since</h6>
                    <p class="text-muted"><?php echo htmlspecialchars($student['created_date']); ?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<?php include 'footer.php';?>
</body>
</html>
