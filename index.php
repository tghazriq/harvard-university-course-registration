<?php
$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="body-login">
    <div class="login-form-group m-3">
        <form name="login" action="login_process.php" method="POST">
            <img src="css/images/harvard-logo.png">
            <h1>Login</h1>

            <?php if ($error != ''): ?>
                <div class="login-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="mb-3">
                <label for="matric" class="form-label">Matric Number</label>
                <input type="text" id="matric" name="matric" class="form-control" placeholder="Enter Matric Number" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" class="form-control" name="password" placeholder="Enter Password" required>
            </div>

            <h2>Don't have an account? Register <a href="register.php">here</a></h2>
            <input type="submit" value="Login" class="btn btn-primary">
        </form>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
