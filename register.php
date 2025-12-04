<?php
require_once 'init.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
    $role     = $_POST['role'] ?? 'user';  // user or psychiatrist

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = 'All fields are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }
    if (!in_array($role, ['user','psychiatrist'])) {
        $errors[] = 'Invalid role.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss', $name, $email, $hash, $role);

        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;

            // If psychiatrist, also create profile
            if ($role === 'psychiatrist') {
                $license_no    = trim($_POST['license_no'] ?? '');
                $specialization = trim($_POST['specialization'] ?? '');
                $bio = trim($_POST['bio'] ?? '');

                $stmt2 = $conn->prepare('INSERT INTO psychiatrist_profiles (user_id, license_no, specialization, bio) VALUES (?,?,?,?)');
                $stmt2->bind_param('isss', $user_id, $license_no, $specialization, $bio);
                $stmt2->execute();
            }

            $_SESSION['flash'] = 'Registration successful. You can now login.';
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Email already in use or database error.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - MindSpace</title>
  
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
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow p-4">
        <h3 class="mb-3 text-center">Create Account</h3>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $e): ?>
                <li><?php echo e($e); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required value="<?php echo e($_POST['name'] ?? ''); ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="<?php echo e($_POST['email'] ?? ''); ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
              <option value="user" <?php echo (($_POST['role'] ?? '') === 'user') ? 'selected' : ''; ?>>User</option>
              <option value="psychiatrist" <?php echo (($_POST['role'] ?? '') === 'psychiatrist') ? 'selected' : ''; ?>>Psychiatrist</option>
            </select>
          </div>

          <div id="psy-fields" style="display: <?php echo (($_POST['role'] ?? '') === 'psychiatrist') ? 'block':'none'; ?>;">
            <div class="mb-3">
              <label class="form-label">License Number</label>
              <input type="text" name="license_no" class="form-control" value="<?php echo e($_POST['license_no'] ?? ''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Specialization</label>
              <input type="text" name="specialization" class="form-control" value="<?php echo e($_POST['specialization'] ?? ''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Bio</label>
              <textarea name="bio" class="form-control"><?php echo e($_POST['bio'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm" class="form-control" required>
          </div>

          <button type="submit" class="btn btn-success w-100">Register</button>
        </form>

        <div class="text-center mt-3">
          <small>Already have an account? <a href="index.php">Login here</a></small>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  const roleSelect = document.querySelector('select[name="role"]');
  const psyFields = document.getElementById('psy-fields');
  if (roleSelect) {
    roleSelect.addEventListener('change', function() {
      psyFields.style.display = this.value === 'psychiatrist' ? 'block' : 'none';
    });
  }
</script>
</body>
</html>
