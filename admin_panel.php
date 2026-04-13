<?php
require_once "config.php";
require_once "includes/auth.php";

// Total staff
$totalStaff = $conn->query("SELECT COUNT(*) as total FROM ict_officers")->fetch_assoc()['total'];

// Pending leaves
$pendingLeaves = $conn->query("SELECT COUNT(*) as total FROM leave_requests WHERE status='Pending'")->fetch_assoc()['total'];

// Total appraisals
$totalAppraisals = $conn->query("SELECT COUNT(*) as total FROM appraisals")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<!-- SIDEBAR -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="#" class="brand-link">
        <span class="brand-text font-weight-light">HR Admin Panel</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column">

                <li class="nav-item">
                    <a href="admin_panel.php" class="nav-link active">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="admin_leave.php" class="nav-link">
                        <i class="nav-icon fas fa-calendar"></i>
                        <p>Leave Requests</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="admin_appraisals.php" class="nav-link">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Appraisals</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="admin_officers.php" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>ICT Staff</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>

            </ul>

        </nav>
    </div>

</aside>

<!-- CONTENT -->
<div class="content-wrapper">

<section class="content-header">
    <div class="container-fluid">
        <h1>Admin Dashboard</h1>
    </div>
</section>

<section class="content">

<div class="row">

    <div class="col-lg-4">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?php echo $totalStaff; ?></h3>
                <p>Total ICT Staff</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?php echo $pendingLeaves; ?></h3>
                <p>Pending Leave Requests</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?php echo $totalAppraisals; ?></h3>
                <p>Total Appraisals</p>
            </div>
        </div>
    </div>

</div>

</section>

</div>

</div>

</body>
</html>