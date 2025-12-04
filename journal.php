<?php require_once "../init.php"; require_login(); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Journal - MindSpace</title>
  <?php include "../components/head.php"; ?>
</head>
<body>

<?php include "../components/navbar.php"; ?>

<div class="container-fluid">
  <div class="row">

    <?php include "../components/sidebar.php"; ?>

    <div class="col-md-9 col-lg-10 p-4">

      <div class="page-header mb-4">
        <h2>📝 Journal Entry</h2>
        <p class="text-muted">Write freely. This is your safe space.</p>
      </div>

      <div class="card glass-card p-4">
        <form method="POST" action="../actions/journal_save.php">

          <div class="mb-3">
            <label class="form-label fw-semibold">Title</label>
            <input type="text" name="title" class="form-control" placeholder="Optional title...">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Mood</label>
            <select name="mood_label" class="form-select" required>
              <option value="">Select mood</option>
              <option>Happy 😊</option>
              <option>Calm 😌</option>
              <option>Stressed 😥</option>
              <option>Anxious 😟</option>
              <option>Sad 😞</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Your Thoughts</label>
            <textarea name="content" class="form-control" rows="6" placeholder="Write anything you feel..." required></textarea>
          </div>

          <button class="btn btn-primary w-100">Save Journal</button>

        </form>
      </div>

    </div>
  </div>
</div>
</body>
</html>
