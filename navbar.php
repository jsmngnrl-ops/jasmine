<nav class="navbar">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <span class="navbar-brand">MindSpace</span>
    <span class="text-white fw-light">
      Hello, <?php echo $_SESSION['name']; ?> (<?php echo $_SESSION['role']; ?>)
    </span>
    <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
  </div>
</nav>
