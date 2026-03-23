<?php
// navbar.php — Role-aware navbar
if (session_status() === PHP_SESSION_NONE) session_start();
$role     = $_SESSION['user_role']  ?? '';
$userName = $_SESSION['user_name']  ?? '';
$isAdmin  = ($role === 'admin');
$isLogged = !empty($_SESSION['user_id']);

// Detect if we're inside /admin/ subfolder
$inAdmin = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false);
$base    = $inAdmin ? '../' : '';
?>
<!DOCTYPE html>
<!-- navbar included — head tags continue below -->
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-dark" style="background:linear-gradient(90deg,#0a1628,#0a58ca);">
  <div class="container-fluid px-3">
    <a class="navbar-brand fw-bold" href="<?=$base?>index.php">
        <i class="bi bi-capsule-pill me-1"></i> New Keshri Medical
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
            <a class="nav-link" href="<?=$base?>index.php"><i class="bi bi-house-fill me-1"></i>Home</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?=$base?>medicine.php"><i class="bi bi-capsule me-1"></i>Medicines</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?=$base?>about.php"><i class="bi bi-info-circle me-1"></i>About</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?=$base?>contact.php"><i class="bi bi-telephone me-1"></i>Contact</a>
        </li>

        <?php if ($isAdmin): ?>
        <!-- Admin-only links -->
        <li class="nav-item">
            <a class="nav-link" href="<?=$base?>search.php"><i class="bi bi-search me-1"></i>Search</a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                <i class="bi bi-shield-lock-fill me-1"></i> Admin
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?=$base?>admin/dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                <li><a class="dropdown-item" href="<?=$base?>alerts.php"><i class="bi bi-bell me-2"></i>Expiry Alerts</a></li>
                <li><a class="dropdown-item" href="<?=$base?>low_stock.php"><i class="bi bi-box-seam me-2"></i>Low Stock</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?=$base?>admin/print_dashboard.php"><i class="bi bi-printer me-2"></i>Print Dashboard</a></li>
                <li><a class="dropdown-item" href="<?=$base?>export.php?filter=all"><i class="bi bi-download me-2"></i>Export CSV</a></li>
            </ul>
        </li>
        <?php endif; ?>
      </ul>

      <!-- Right side: User info / Login -->
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if ($isLogged): ?>
            <li class="nav-item me-2">
                <span class="navbar-text text-white-50 small">
                    <i class="bi bi-person-circle me-1"></i>
                    <?=htmlspecialchars($userName)?>
                    <span class="badge ms-1 <?=$isAdmin?'bg-danger':'bg-success'?>" style="font-size:0.7rem">
                        <?=strtoupper($role)?>
                    </span>
                </span>
            </li>
            <?php if ($isAdmin): ?>
            <li class="nav-item me-2">
                <a class="btn btn-sm btn-outline-warning" href="<?=$base?>admin/dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="btn btn-sm btn-outline-light" href="<?=$base?>logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="btn btn-sm btn-outline-light" href="<?=$base?>login.php">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>