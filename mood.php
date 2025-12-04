<?php require_once "../init.php"; require_login(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Mood Log - MindSpace</title>
  <?php include "../components/head.php"; ?>
</head>
<body>

<?php include "../components/navbar.php"; ?>

<div class="container-fluid">
  <div class="row">

    <?php include "../components/sidebar.php"; ?>

    <div class="col-md-9 col-lg-10 p-4">

      <div class="page-header mb-4">
        <h2>😊 Mood Log</h2>
        <p class="text-muted">Track how you feel throughout the day.</p>
      </div>

      <div class="card glass-card p-4">
        <form method="POST" action="../actions/mood_save.php" class="row g-4">

          <div class="col-md-4">
            <label class="form-label fw-semibold">Mood</label>
            <input type="text" name="mood" class="form-control" placeholder="e.g. Happy" required>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold">Intensity (1–10)</label>
            <input type="number" min="1" max="10" name="intensity" class="form-control">
          </div>

          <div class="col-md-5">
            <label class="form-label fw-semibold">Note / Trigger</label>
            <input type="text" name="note" class="form-control" placeholder="Optional">
          </div>

          <div class="col-12">
            <button class="btn btn-secondary w-100">Log Mood</button>
          </div>

        </form>
      </div>

    </div>
  </div>
</div>

</body>
</html>
