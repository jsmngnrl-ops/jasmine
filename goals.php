<?php require_once "../init.php"; require_login(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Goals - MindSpace</title>
  <?php include "../components/head.php"; ?>
</head>
<body>

<?php include "../components/navbar.php"; ?>

<div class="container-fluid">
  <div class="row">
    <?php include "../components/sidebar.php"; ?>

    <div class="col-md-9 col-lg-10 p-4">

      <div class="page-header mb-4">
        <h2>🎯 Goals</h2>
        <p class="text-muted">Set meaningful goals to improve your well-being.</p>
      </div>

      <div class="card glass-card p-4 mb-4">
        <form method="POST" action="../actions/goal_save.php" class="row g-3">
          
          <div class="col-md-6">
            <label class="form-label fw-semibold">Goal Title</label>
            <input type="text" name="title" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold">Target Date</label>
            <input type="date" name="target_date" class="form-control">
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold">Description</label>
            <textarea name="description" class="form-control"></textarea>
          </div>

          <div class="col-12">
            <button class="btn btn-success w-100">Add Goal</button>
          </div>

        </form>
      </div>

      <div class="card glass-card p-4">
        <h4 class="mb-3">My Goals</h4>
        <hr>
        <?php
        $goals = $conn->query("SELECT * FROM goals WHERE user_id=$user_id ORDER BY created_at DESC");
        while ($g = $goals->fetch_assoc()):
        ?>
          <div class="list-group-item goal-item mb-3">
            <strong><?= e($g['title']); ?></strong>
            <br>
            <small class="text-muted">
              <?= $g['target_date'] ? "🎯 Due: " . e($g['target_date']) : "No deadline" ?>
            </small>
            <br>
            <span class="badge bg-primary mt-2"><?= e($g['status']); ?></span>
          </div>
        <?php endwhile; ?>
      </div>

    </div>
  </div>
</div>

</body>
</html>
