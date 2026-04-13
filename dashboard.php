<?php
require_once "config.php";

// ===============================
// SECURE SESSION HANDLING
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================
// AUTH PROTECTION (LOGIN CHECK)
// ===============================
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// ===============================
// UPDATE STATUS
// ===============================
if(isset($_POST['update_status'])){
    $newStatus = $_POST['status'];
    $userId = $_SESSION['user_id'];

    $stmt = $conn->prepare("UPDATE ict_officers SET status=? WHERE id=?");
    $stmt->bind_param("si", $newStatus, $userId);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}

// ===============================
// SYSTEM STATS
// ===============================
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM ict_officers");
$totalOfficers = $totalResult->fetch_assoc()['total'];

$availableResult = $conn->query("SELECT COUNT(*) AS available FROM ict_officers WHERE status='available'");
$availableOfficers = $availableResult->fetch_assoc()['available'];

$busyOfficers = $totalOfficers - $availableOfficers;

// ===============================
// USER INFO
// ===============================
$userResult = $conn->query("SELECT status, username FROM ict_officers WHERE id=".$_SESSION['user_id']);
$userRow = $userResult->fetch_assoc();

$currentStatus = $userRow['status'];
$username = $userRow['username'];

// ===============================
// GREETING
// ===============================
$hour = date("H");

if($hour < 12){
    $greeting = "Good morning";
} elseif($hour < 18){
    $greeting = "Good afternoon";
} else {
    $greeting = "Good evening";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ICT Officers Dashboard</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

<!-- NAVBAR -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a href="logout.php" class="nav-link">
                Logout <i class="fas fa-sign-out-alt"></i>
            </a>
        </li>
    </ul>
</nav>

<!-- SIDEBAR -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="#" class="brand-link">
        <span class="brand-text font-weight-light"><strong>ICT Dashboard</strong></span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">

            <ul class="nav nav-pills nav-sidebar flex-column">

                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link active">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="profile.php" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>My Profile</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="leave_form.php" class="nav-link">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Leave Form</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="appraisal_step1.php" class="nav-link">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Appraisal Form</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="admin_officers.php" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>All ICT Officers</p>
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

    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0"><?php echo $greeting . ", " . htmlspecialchars($username) . " 👋"; ?></h1>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">

            <!-- STATS -->
            <div class="row">

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?php echo $totalOfficers; ?></h3>
                            <p>Total ICT Officers</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?php echo $availableOfficers; ?></h3>
                            <p>Available Officers</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?php echo $busyOfficers; ?></h3>
                            <p>Busy / Offline Officers</p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- CHART + STATUS -->
            <div class="row">

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3>Officer Status Chart</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <h3>Update Your Status</h3>
                        </div>
                        <div class="card-body">

                            <form method="POST">

                                <select name="status" class="form-control" required>
                                    <option value="">-- Select Status --</option>
                                    <option value="available" <?= $currentStatus=='available'?'selected':''; ?>>Available</option>
                                    <option value="busy" <?= $currentStatus=='busy'?'selected':''; ?>>Busy</option>
                                    <option value="offline" <?= $currentStatus=='offline'?'selected':''; ?>>Offline</option>
                                </select>

                                <button type="submit" name="update_status" class="btn btn-primary mt-2">
                                    Update
                                </button>

                            </form>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

</div>

</div>

<!-- CHART SCRIPT -->
<script>
const ctx = document.getElementById('statusChart').getContext('2d');

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Available', 'Busy/Offline'],
        datasets: [{
            data: [<?php echo $availableOfficers; ?>, <?php echo $busyOfficers; ?>],
            backgroundColor: ['#28a745', '#dc3545']
        }]
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>

