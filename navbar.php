<nav class="navbar navbar-expand-lg navbar-dark bg-dark custom-navbar">
  <div class="container-fluid">
    
    <a class="navbar-brand" href="main_menu.php">
      <img src="/css/images/harvard-logo.png" alt="Logo" width="35" height="40" class="d-inline-block align-text-top">
      Harvard University
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
      aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
  
    <div class="collapse navbar-collapse" id="navbarNav">
      
      <ul class="nav-underline navbar-nav ms-auto d-flex align-items-center">
        <li class="nav-item">
          <a class="nav-link" href="main_menu.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="profile.php">My Profile</a>
        </li>
        <div class="dropdown" data-bs-theme="dark">
          <li class="nav-item dropdown" >
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Actions
          </a>
          <ul class="dropdown-menu" aria-labelledby="dropdownMenuButtonDark">
            <li><a class="dropdown-item" href="enroll_page.php">Register</a></li>
            <li><a class="dropdown-item" href="my_courses.php">Drop</a></li>
          </ul>
        </li>
        </div>
        <li class="nav-item d-flex align-items-center">
          <a class="nav-link" href="logout.php" title="Logout">
            <img src="css/images/logout.png" alt="Logout" style="height:24px;">
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>
