<?php
session_start();
include "config.php";

// Check if user logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Restrict to admin only
if($_SESSION['role'] != 'admin'){
    header("Location: dashboard.php");
    exit();
}

// Get all ICT officers ordered by department
$result = $conn->query("SELECT * FROM ict_officers ORDER BY department ASC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All ICT Officers</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
<ul class="navbar-nav ml-auto">
<li class="nav-item">
<a href="logout.php" class="nav-link">Logout</a>
</li>
</ul>
</nav>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
<a href="#" class="brand-link">
<span class="brand-text font-weight-light">ICT Dashboard</span>
</a>

<div class="sidebar">
<nav class="mt-2">
<ul class="nav nav-pills nav-sidebar flex-column">

<li class="nav-item">
<a href="dashboard.php" class="nav-link">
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
<a href="admin_officers.php" class="nav-link active">
<i class="nav-icon fas fa-users"></i>
<p>All ICT Officers</p>
</a>
</li>

</ul>
</nav>
</div>
</aside>

<!-- Content Wrapper -->
<div class="content-wrapper">

<section class="content">
<div class="container-fluid">

<div class="card mt-3">
<div class="card-header">
<h3 class="card-title">ICT Officers by Department</h3>
</div>

<div class="card-body table-responsive">

<table class="table table-bordered table-striped">
<thead>
<tr>
<th>Username</th>
<th>Department</th>
<th>Status</th>
<th>Skills</th>
<th>Duties</th>
<th>Education</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td><?php echo htmlspecialchars($row['username']); ?></td>

<td>
<?php echo !empty($row['department']) ? htmlspecialchars($row['department']) : 'Not Set'; ?>
</td>

<td>
<?php
$status = $row['status'];

if($status == "available"){
    echo "<span class='badge badge-success'>Available</span>";
}
elseif($status == "busy"){
    echo "<span class='badge badge-warning'>Busy</span>";
}
else{
    echo "<span class='badge badge-secondary'>Offline</span>";
}
?>
</td>

<td>
<?php echo !empty($row['skills']) ? htmlspecialchars($row['skills']) : '-'; ?>
</td>

<td>
<?php echo !empty($row['duties']) ? htmlspecialchars($row['duties']) : '-'; ?>
</td>

<td>
<?php echo !empty($row['education']) ? htmlspecialchars($row['education']) : '-'; ?>
</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>
</section>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>