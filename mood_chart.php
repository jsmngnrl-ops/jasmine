<?php require_once "../init.php"; require_login();

$mood_dates = [];
$mood_intensity = [];

$stmt = $conn->prepare("SELECT intensity, DATE(created_at) AS d FROM mood_logs WHERE user_id=? ORDER BY created_at ASC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$res = $stmt->get_result();

while ($m = $res->fetch_assoc()) {
  $mood_dates[] = $m['d'];
  $mood_intensity[] = $m['intensity'];
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Mood Chart - MindSpace</title>
  <?php include "../components/head.php"; ?>
</head>
<body>

<?php include "../components/navbar.php"; ?>

<div class="container-fluid">
  <div class="row">

    <?php include "../components/sidebar.php"; ?>

    <div class="col-md-9 col-lg-10 p-4">

      <div class="page-header mb-4">
        <h2>📊 Mood Trend Chart</h2>
        <p class="text-muted">Your emotional journey visualized.</p>
      </div>

      <div class="glass-card p-4">
        <canvas id="moodChart" height="150"></canvas>
      </div>

      <script>
      new Chart(document.getElementById('moodChart'), {
        type: 'line',
        data: {
          labels: <?php echo json_encode($mood_dates); ?>,
          datasets: [{
            label: 'Mood Intensity',
            data: <?php echo json_encode($mood_intensity); ?>,
            borderColor: '#5271ff',
            backgroundColor: 'rgba(82,113,255,0.20)',
            borderWidth: 3,
            tension: 0.4,
            pointRadius: 5
          }]
        }
      });
      </script>

    </div>
  </div>
</div>

</body>
</html>
