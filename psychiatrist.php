<?php require_once "../init.php"; require_login(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>My Psychiatrist - MindSpace</title>
  <?php include "../components/head.php"; ?>
</head>
<body>

<?php include "../components/navbar.php"; ?>

<div class="container-fluid">
  <div class="row">

    <?php include "../components/sidebar.php"; ?>

    <div class="col-md-9 col-lg-10 p-4">

      <div class="page-header mb-4">
        <h2>👩‍⚕️ My Psychiatrist</h2>
        <p class="text-muted">Your assigned mental wellness professional.</p>
      </div>

      <div class="glass-card p-4">
        <?php
        $stmt = $conn->prepare("
          SELECT u.id, u.name
          FROM user_psychiatrist up 
          JOIN users u ON up.psychiatrist_id = u.id
          WHERE up.user_id = ? AND up.status='active'
        ");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();
        ?>

        <?php if ($current): ?>

          <h3 class="fw-bold"><?= e($current['name']) ?></h3>
          <p class="text-muted">Active Psychiatrist</p>

        <?php else: ?>

          <h4>Select a Psychiatrist</h4>
          <form method="POST" action="../actions/link_psychiatrist.php">

            <select name="psychiatrist_id" class="form-select mb-3" required>
              <option value="">Choose...</option>
              <?php foreach ($psychiatrists as $p): ?>
                <option value="<?= $p['id'] ?>"><?= e($p['name']); ?></option>
              <?php endforeach; ?>
            </select>

            <button class="btn btn-primary w-100">Assign Psychiatrist</button>

          </form>

        <?php endif; ?>

      </div>

    </div>
  </div>
</div>

</body>
</html>
