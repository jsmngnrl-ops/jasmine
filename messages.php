<?php
require_once "../init.php";
require_login();

$stmt = $conn->prepare("
  SELECT m.*, s.name AS sender_name, r.name AS receiver_name
  FROM messages m
  JOIN users s ON m.sender_id=s.id
  JOIN users r ON m.receiver_id=r.id
  WHERE m.sender_id=? OR m.receiver_id=?
  ORDER BY m.sent_at DESC
");
$stmt->bind_param("ii", $_SESSION['user_id'], $_SESSION['user_id']);
$stmt->execute();
$messages = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Messages - MindSpace</title>
  <?php include "../components/head.php"; ?>
</head>
<body>

<?php include "../components/navbar.php"; ?>

<div class="container-fluid">
  <div class="row">
    
    <?php include "../components/sidebar.php"; ?>

    <div class="col-md-9 col-lg-10 p-4">

      <div class="page-header mb-4">
        <h2>💬 Messages</h2>
        <p class="text-muted">Chat with your psychiatrist or support connection.</p>
      </div>

      <!-- SEND MESSAGE -->
      <div class="card glass-card p-4 mb-4">
        <form method="POST" action="../actions/message_send.php" class="row g-3">
          
          <div class="col-md-3">
            <label class="form-label fw-semibold">To (User ID)</label>
            <input type="number" name="receiver_id" class="form-control" required>
          </div>

          <div class="col-md-9">
            <label class="form-label fw-semibold">Message</label>
            <textarea name="content" class="form-control" required></textarea>
          </div>

          <div class="col-12">
            <button class="btn btn-primary w-100">Send Message</button>
          </div>

        </form>
      </div>

      <!-- CHAT HISTORY -->
      <?php while ($m = $messages->fetch_assoc()): ?>
        <div class="chat-bubble <?= ($m['sender_id']==$_SESSION['user_id'])?'me':'other'; ?>">
          <div class="bubble">
            <?= nl2br(e($m['content'])); ?>
          </div>
          <small class="timestamp"><?= e($m['sent_at']); ?></small>
        </div>
      <?php endwhile; ?>

    </div>

  </div>
</div>

</body>
</html>
