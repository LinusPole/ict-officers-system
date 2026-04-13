<?php
// ===============================
// SAFE SESSION START
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================
// SAVE STEP 1 DATA SAFELY
// ===============================
if (!empty($_POST)) {
    foreach ($_POST as $key => $value) {
        $_SESSION[$key] = $value;
    }
}

// DEBUG (REMOVE LATER IF YOU WANT)
// error_reporting(E_ALL);
// ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Performance Ratings</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container employment-page">
<div class="card employment-card">

<!-- ===============================
     STEP 2 FORM
================================ -->
<form method="POST" action="appraisal_submit.php">

<h2>Section 2: Performance Ratings</h2>

<label>Teamwork</label>
<select name="teamwork" required>
    <option value="">-- Select Rating --</option>
    <option value="1">1 - Poor</option>
    <option value="2">2 - Fair</option>
    <option value="3">3 - Good</option>
    <option value="4">4 - Very Good</option>
    <option value="5">5 - Excellent</option>
</select>

<label>Communication</label>
<select name="communication" required>
    <option value="">-- Select Rating --</option>
    <option value="1">1 - Poor</option>
    <option value="2">2 - Fair</option>
    <option value="3">3 - Good</option>
    <option value="4">4 - Very Good</option>
    <option value="5">5 - Excellent</option>
</select>

<label>Productivity</label>
<select name="productivity" required>
    <option value="">-- Select Rating --</option>
    <option value="1">1 - Poor</option>
    <option value="2">2 - Fair</option>
    <option value="3">3 - Good</option>
    <option value="4">4 - Very Good</option>
    <option value="5">5 - Excellent</option>
</select>

<label>Attendance</label>
<select name="attendance" required>
    <option value="">-- Select Rating --</option>
    <option value="1">1 - Poor</option>
    <option value="2">2 - Fair</option>
    <option value="3">3 - Good</option>
    <option value="4">4 - Very Good</option>
    <option value="5">5 - Excellent</option>
</select>

<label>Comments</label>
<textarea name="comments" placeholder="Write any supervisor comments here..."></textarea>

<button type="submit">Submit Appraisal</button>

</form>

</div>
</div>

</body>
</html>