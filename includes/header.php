<?php

include_once(__DIR__ . '/../config/db.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iron Man - Command Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/gym_management/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-iron p-3 shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand navbar-brand-tracking text-warning" href="/gym_management/index.php">
            ⚡ IRON MAN <span class="text-light fw-light fs-6">GYM</span>
        </a>
        
        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#topNavbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="topNavbarNav">
            <div class="ms-auto d-flex align-items-center gap-2 mt-3 mt-lg-0">
                <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_role'])): ?>
                    <div class="me-3 d-none d-md-block text-end">
                        <small class="text-muted d-block" style="font-size: 0.7rem;">AUTHENTICATED OPERATOR</small>
                        <span class="fw-bold <?php echo ($_SESSION['user_role'] === 'Admin') ? 'text-info' : 'text-warning'; ?>">
                            <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Session User'); ?>
                        </span>
                    </div>
                    
                    <?php if ($_SESSION['user_role'] === 'Admin'): ?>
                        <a href="/gym_management/admin/dashboard.php" class="btn btn-outline-info btn-sm tracking-wider fw-bold px-3">ADMIN MATRIX</a>
                    <?php else: ?>
                        <a href="/gym_management/member/dashboard.php" class="btn btn-outline-warning btn-sm tracking-wider fw-bold px-3">MEMBER HUB</a>
                    <?php endif; ?>
                    
                    <a href="/gym_management/login.php?action=logout" class="btn btn-danger btn-sm px-3 fw-bold">SIGN OUT</a>
                <?php else: ?>
                    <a href="/gym_management/login.php" class="btn btn-outline-light btn-sm px-3">SIGN IN</a>
                    <a href="/gym_management/register.php" class="btn btn-warning btn-sm fw-bold px-3 text-dark">JOIN WORKSPACE</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1">