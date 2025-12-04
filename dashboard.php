<?php
require_once 'init.php';
require_login();

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

/* ============================
   LOAD PSYCHIATRISTS 
   ============================ */
$psychiatrists = [];
if ($role === 'user') {
    $q = $conn->query("SELECT id, name FROM users WHERE role='psychiatrist' ORDER BY name");
    while ($row = $q->fetch_assoc()) $psychiatrists[] = $row;
}

/* ============================
   LOAD CURRENT PSYCHIATRIST
   ============================ */
$current_psy = null;
if ($role === 'user') {
    $stmt = $conn->prepare("
        SELECT u.id, u.name 
        FROM user_psychiatrist up 
        JOIN users u ON up.psychiatrist_id = u.id 
        WHERE up.user_id = ? AND up.status='active' LIMIT 1
    ");
    $stmt->bind_param('i', $user_id);
    $stmt->execute();
    $current_psy = $stmt->get_result()->fetch_assoc();
}

/* ============================
   LOAD MESSAGES
   ============================ */
$stmt = $conn->prepare("
    SELECT m.*, s.name AS sender_name, r.name AS receiver_name
    FROM messages m
    JOIN users s ON m.sender_id = s.id
    JOIN users r ON m.receiver_id = r.id
    WHERE m.sender_id = ? OR m.receiver_id = ?
    ORDER BY m.sent_at DESC
    LIMIT 20
");
$stmt->bind_param('ii', $user_id, $user_id);
$stmt->execute();
$messages = $stmt->get_result();

/* ============================
   MOOD CHART DATA
   ============================ */
$mood_dates = [];
$mood_intensity = [];

if ($role === 'user') {
    $moodQuery = $conn->prepare("
        SELECT intensity, DATE(created_at) AS d 
        FROM mood_logs 
        WHERE user_id=? 
        ORDER BY created_at ASC LIMIT 14
    ");
    $moodQuery->bind_param("i", $user_id);
    $moodQuery->execute();
    $moodData = $moodQuery->get_result();

    while ($m = $moodData->fetch_assoc()) {
        $mood_dates[] = $m['d'];
        $mood_intensity[] = $m['intensity'] ?: 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MindSpace Dashboard</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Custom Theme -->
  <link rel="stylesheet" href="assets/mindspace-theme.css">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <span class="navbar-brand">MindSpace</span>
    <span class="text-white">Hello, <?php echo e($name); ?> (<?php echo e($role); ?>)</span>
    <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">

    <!-- SIDEBAR -->
    <div id="sidebar" class="col-md-3 col-lg-2">
      <h5 class="mt-3">Menu</h5>
      <ul class="nav flex-column mb-3">
        <?php if ($role === 'user'): ?>
        <li class="nav-item"><a href="pages/journal.php" class="nav-link">📝 Journal</a></li>
        <li class="nav-item"><a href="pages/mood.php" class="nav-link">😊 Mood Log</a></li>
        <li class="nav-item"><a href="pages/mood_chart.php" class="nav-link">📊 Mood Chart</a></li>
        <li class="nav-item"><a href="pages/goals.php" class="nav-link">🎯 Goals</a></li>
        <li class="nav-item"><a href="pages/psychiatrist.php" class="nav-link">👩‍⚕️ My Psychiatrist</a></li>
        <li class="nav-item"><a href="pages/messages.php" class="nav-link">💬 Messages</a></li>
        <?php elseif ($role === 'psychiatrist'): ?>
          <li class="nav-item"><a href="#clients" class="nav-link">🧍 My Clients</a></li>
          <li class="nav-item"><a href="#messages" class="nav-link">💬 Messages</a></li>
        <?php else: ?>
          <li class="nav-item"><a href="#users" class="nav-link">👤 All Users</a></li>
          <li class="nav-item"><a href="#psychs" class="nav-link">👨‍⚕️ Psychiatrists</a></li>
        <?php endif; ?>
      </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="col-md-9 col-lg-10 p-4">

      <!-- WELCOME BANNER -->
      <div class="welcome-banner mb-4">
        <h2>Welcome, <?php echo e($name); ?> 👋</h2>
        <p>Take a moment today to breathe, reflect, and grow.</p>
      </div>

      <?php if ($role === 'user'): ?>

        <!-- JOURNAL -->
        <section id="journal" class="mb-4">
          <h4>📝 Journal Entry</h4>
          <div class="card p-4">
            <form method="POST" action="journal_save.php">
              <div class="mb-3">
                <input type="text" name="title" class="form-control" placeholder="Title (optional)">
              </div>
              <div class="mb-3">
                <select name="mood_label" class="form-select" required>
                  <option value="">Select mood</option>
                  <option>Happy</option>
                  <option>Calm</option>
                  <option>Stressed</option>
                  <option>Anxious</option>
                  <option>Sad</option>
                </select>
              </div>
              <div class="mb-3">
                <textarea name="content" class="form-control" rows="4" placeholder="Write your thoughts..." required></textarea>
              </div>
              <button class="btn btn-primary w-100">Save Journal</button>
            </form>
          </div>
        </section>

        <!-- MOOD LOG -->
        <section id="mood" class="mb-4">
          <h4>😊 Log Your Mood</h4>
          <div class="card p-4">
            <form method="POST" action="mood_save.php" class="row g-2">

              <div class="col-md-4">
                <input type="text" name="mood" class="form-control" placeholder="Mood (e.g. Happy)" required>
              </div>

              <div class="col-md-3">
                <input type="number" min="1" max="10" name="intensity" class="form-control" placeholder="Intensity (1–10)">
              </div>

              <div class="col-md-5">
                <input type="text" name="note" class="form-control" placeholder="Note / Trigger (optional)">
              </div>

              <div class="col-12 mt-3">
                <button class="btn btn-secondary w-100">Log Mood</button>
              </div>

            </form>
          </div>
        </section>

        <!-- MOOD CHART -->
        <section id="mood_chart" class="mb-4">
          <h4>📊 Mood Trend</h4>
          <canvas id="moodTrendChart" height="100"></canvas>
        </section>

        <!-- RENDER CHART -->
        <script>
        const moodCtx = document.getElementById('moodTrendChart');

        new Chart(moodCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($mood_dates); ?>,
                datasets: [{
                    label: 'Mood Intensity (1–10)',
                    data: <?php echo json_encode($mood_intensity); ?>,
                    borderColor: '#5271ff',
                    backgroundColor: 'rgba(82,113,255,0.18)',
                    borderWidth: 3,
                    tension: 0.35,
                    pointRadius: 4
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true, max: 10 }
                }
            }
        });
        </script>

      <?php endif; ?>


      <!-- =======================
           MESSAGES (CHAT UI)
           ======================= -->
      <section id="messages" class="mb-5">
        <h4>💬 Messages</h4>

        <div class="card p-3 mb-3">
          <form method="POST" action="message_send.php" class="row g-2">
            <div class="col-md-4">
              <input type="number" name="receiver_id" class="form-control" placeholder="Receiver ID" required>
            </div>
            <div class="col-md-8">
              <textarea name="content" class="form-control" placeholder="Write a message..." required></textarea>
            </div>
            <div class="col-12 mt-2">
              <button class="btn btn-primary w-100">Send Message</button>
            </div>
          </form>
        </div>

        <!-- Chat UI -->
        <?php while ($m = $messages->fetch_assoc()): ?>
        <div class="chat-bubble <?php echo ($m['sender_id'] == $user_id ? 'me' : 'other'); ?>">
          <div class="bubble">
            <?= nl2br(e($m['content'])); ?>
          </div>
          <small class="timestamp"><?= e($m['sent_at']); ?></small>
        </div>
        <?php endwhile; ?>

      </section>

    </div>
  </div>
</div>


<!-- ============================
     FLOATING QUICK ADD BUTTON
     ============================ -->
<a href="#quickActionsModal" 
   class="quick-add-btn" 
   data-bs-toggle="modal">+</a>


<!-- ============================
     QUICK ACTIONS MODAL
     ============================ -->
<div class="modal fade" id="quickActionsModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <h4 class="mb-3">Quick Actions</h4>
      <a href="#journal" class="btn btn-primary w-100 mb-2">Write Journal</a>
      <a href="#mood" class="btn btn-secondary w-100 mb-2">Log Mood</a>
      <a href="#goals" class="btn btn-success w-100">Add Goal</a>
    </div>
  </div>
</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
