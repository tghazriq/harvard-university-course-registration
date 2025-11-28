<?php
session_start();
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
if (!isset($_SESSION['student_id'])) {
    header('Location: index.php');
    exit;
}
?>
<?php include 'header.php';?>
<?php include 'navbar.php';?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    
    <title>Main Menu</title>
</head>
    <body>

<div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="css/images/harvard-1.jpg" class="d-block w-100"  style="height:600px; object-fit:cover; object-position: center;" alt="...">
      <div class="carousel-caption">
        <h5>Harvard University</h5>
        <p>“A world-leading institution committed to excellence in teaching, research, and innovation.”</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="css/images/harvard-2.jpg" class="d-block w-100" style="height:600px; object-fit:cover;" alt="...">
      <div class="carousel-caption">
        <h5>History & Legacy</h5>
        <p>“Founded in 1636, Harvard stands as the oldest higher education institution in the United States.”</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="css/images/harvard-3.jpg" class="d-block w-100" style="height:600px; object-fit:cover;" alt="...">
      <div class="carousel-caption">
        <h5>Campus & Community</h5>
        <p>“A vibrant academic community with global impact, diverse perspectives, and endless opportunities.”</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<div class="container">
  <h1 class="text-center my-4">News</h1>
  <div class="row row-cols-1 row-cols-md-3 g-4">
    <div class="col">
      <div class="card h-100">
        <img src="css/images/img-1.jpg" class="card-img-top card-img-fixed " alt="...">
        <div class="card-body">
          <h5 class="card-title">Registration Day!</h5>
          <p class="card-text">Greetings students! The semester break has ended. Now let's register your courses today. Click the button below for registration.</p>
          <a href="enroll_page.php" class="btn btn-outline-dark">Click Here</a>
        </div>
        <div class="card-footer">
          <small class="text-body-secondary">Last updated 3 mins ago</small>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card h-100">
        <img src="css/images/img-3.jpg" class="card-img-top card-img-fixed " alt="...">
        <div class="card-body">
          <h5 class="card-title">Total Students Registered</h5>
          <p class="card-text">Feeling alone? Worry not! Check out how many students has enroll. Click the button below to check number of register.</p>
          <a href="dashboard.php" class="btn btn-outline-dark">Click Here</a>
        </div>
        <div class="card-footer">
          <small class="text-body-secondary">Last updated 3 mins ago</small>
        </div>
      </div>
    </div>
    <div class="col">
      <div class="card h-100">
        <img src="css/images/img-2.jpg" class="card-img-top card-img-fixed " alt="...">
        <div class="card-body">
          <h5 class="card-title">Available Courses</h5>
          <p class="card-text">A new semester means a new syllabus. Check out here for courses that are available to enroll! Click the button below to check the courses.</p>
          <a href="courses.php" class="btn btn-outline-dark">Click Here</a>
        </div>
        <div class="card-footer">
          <small class="text-body-secondary">Last updated 3 mins ago</small>
        </div>
      </div>
        </div>
    </div>
</div>


<div class="d-flex justify-content-center mt-4 mb-4"> 
  <div class="ratio ratio-16x9" style="width: 70vw; max-width: 960px;">
    <iframe src="https://www.youtube.com/embed/t5akgsQsOSk?si=rWUG9vphYcI-lZtm"
      title="Harvard University"
      allowfullscreen>
    </iframe>
  </div>
</div>

<?php include 'footer.php';?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </body>
     
</html>






