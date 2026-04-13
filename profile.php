<?php
session_start();
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['user_id'];

// Update profile
if(isset($_POST['update_profile'])){
    $department = $_POST['department'];
    $education = $_POST['education'];
    $skills = $_POST['skills'];
    $duties = $_POST['duties'];

    $stmt = $conn->prepare("UPDATE ict_officers 
        SET department=?, education=?, skills=?, duties=? 
        WHERE id=?");
    $stmt->bind_param("ssssi", $department, $education, $skills, $duties, $userId);
    $stmt->execute();
    $stmt->close();

    $success = "Profile updated successfully!";
}

$result = $conn->query("SELECT * FROM ict_officers WHERE id=$userId");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>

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
<a href="profile.php" class="nav-link active">
<i class="nav-icon fas fa-user"></i>
<p>My Profile</p>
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
<h3 class="card-title"><strong>Update Your Profile</strong></h3>
</div>

<div class="card-body">

<?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>

<form method="POST">

<div class="form-group">
<label>Department</label>
<input type="text" name="department" class="form-control"
value="<?php echo htmlspecialchars($user['department']); ?>">
</div>

<div class="form-group">
<label>Education Background</label>
<textarea name="education" class="form-control" rows="3"><?php echo htmlspecialchars($user['education']); ?></textarea>
</div>

<div class="form-group">
<label>Skills</label>
<textarea name="skills" class="form-control" rows="3"><?php echo htmlspecialchars($user['skills']); ?></textarea>
</div>

<div class="form-group">
<label>Duties & Responsibilities</label>
<textarea name="duties" class="form-control" rows="3"><?php echo htmlspecialchars($user['duties']); ?></textarea>
</div>

<button type="submit" name="update_profile" class="btn btn-primary">
Update Profile
</button>

</form>

</div>
</div>

</div>
</section>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>