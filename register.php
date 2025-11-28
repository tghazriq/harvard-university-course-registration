<?php
$error = $_GET['error'] ?? '';
?>

<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-register m-3">
    <div class="register-form-group">
        <form name="register" action="process.php" method="POST">
            <img src="css/images/harvard-logo.png">
            <h1>Registration</h1>
            
            <?php if ($error != ''): ?>
                <div class="login-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter Full Name" required>
            </div>

            <div class="mb-3">
                <label for="matric" class="form-label">Matric Number</label>
                <input type="text" id="matric" name="matric" class="form-control" placeholder="Enter Matric Number" required>
            </div>

            <div class="mb-3">
                <label for="class" class="form-label">Class</label>
                <input type="text" id="class" name="class" class="form-control" placeholder="Enter Class">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" class="form-control" name="password" placeholder="Enter Password" required>
            </div>

            <h2>Already have an account? Login <a href="index.php">here</a></h2>
            <input type="submit" value="Register" class="btn btn-primary">
        </form>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
