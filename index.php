<?php require_once 'init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MindSpace Login</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Custom Theme -->
  <link rel="stylesheet" href="assets/mindspace-theme.css">
</head>

<body class="bg-light">
<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
  <div class="card shadow p-4" style="max-width:400px;width:100%;">
    <h3 class="text-center mb-3">MindSpace Login</h3>

    <?php if (!empty($_SESSION['flash'])): ?>
      <div class="alert alert-info py-2"><?php echo e($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button type="submit" class="btn btn-primary w-100 mb-2">Login</button>
    </form>

    <div class="text-center mt-2">
      <small>Don't have an account? <a href="register.php">Register here</a></small>
    </div>
  </div>
</div>
</body>
</html>
