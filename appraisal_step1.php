<?php
// ===============================
// SAFE SESSION START (NO ERRORS)
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===============================
// ERROR DEBUGGING (REMOVE IN PRODUCTION LATER)
// ===============================
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employment Details</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container employment-page">
<div class="card employment-card">

<!-- ===============================
     EMPLOYMENT FORM START
================================ -->
<form method="POST" action="appraisal_step2.php">

<h2>Section 1: Employment Details</h2>

<label>Appraisal Period</label>
<input type="text" name="appraisal_period" required>

<label>Personal Number</label>
<input type="text" name="personal_number" required>

<label>Surname</label>
<input type="text" name="surname" required>

<label>First Name</label>
<input type="text" name="firstname" required>

<label>Other Names</label>
<input type="text" name="othernames">

<label>Designation</label>
<input type="text" name="designation">

<label>Terms of Service</label>
<select name="terms_of_service" required>
    <option value="Permanent">Permanent</option>
    <option value="Contract">Contract</option>
</select>

<label>Job Group / Pay Grade</label>
<input type="text" name="job_group">

<label>Ministry / State Department</label>
<input type="text" name="ministry">

<label>Directorate / Division</label>
<input type="text" name="directorate">

<label>Section / Unit</label>
<input type="text" name="section_unit">

<label>Duty Station</label>
<input type="text" name="duty_station">

<label>Supervisor Name</label>
<input type="text" name="supervisor_name">

<label>Supervisor Designation</label>
<input type="text" name="supervisor_designation">

<button type="submit">Next → Performance Section</button>

</form>

<!-- ===============================
     FORM END
================================ -->

</div>
</div>

</body>
</html>