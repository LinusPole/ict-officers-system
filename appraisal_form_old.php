<?php
session_start();
require_once "config.php";
require_once "includes/auth.php";

$success = "";

// ===============================
// HANDLE FORM SUBMISSION
// ===============================
if(isset($_POST['submit_appraisal'])){

    $user_id = $_SESSION['user_id'];

    $appraisal_period = $_POST['appraisal_period'];
    $personal_number = $_POST['personal_number'];
    $surname = $_POST['surname'];
    $firstname = $_POST['firstname'];
    $othernames = $_POST['othernames'];
    $designation = $_POST['designation'];
    $terms_of_service = $_POST['terms_of_service'];
    $job_group = $_POST['job_group'];
    $ministry = $_POST['ministry'];
    $directorate = $_POST['directorate'];
    $division = $_POST['division'];
    $section_unit = $_POST['section_unit'];
    $duty_station = $_POST['duty_station'];
    $supervisor_name = $_POST['supervisor_name'];
    $supervisor_designation = $_POST['supervisor_designation'];

    $teamwork = $_POST['teamwork'];
    $communication = $_POST['communication'];
    $productivity = $_POST['productivity'];
    $attendance = $_POST['attendance'];
    $comments = $_POST['comments'];

    // ===============================
    // FIXED INSERT QUERY
    // ===============================
    $stmt = $conn->prepare("INSERT INTO appraisals 
    (user_id, appraisal_period, personal_number, surname, firstname, othernames,
    designation, terms_of_service, job_group, ministry, directorate, division,
    section_unit, duty_station, supervisor_name, supervisor_designation,
    teamwork, communication, productivity, attendance, comments)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    // ===============================
    // FIXED bind_param TYPES
    // ===============================
    $stmt->bind_param(
        "issssssssssssssssiiis",
        $user_id,
        $appraisal_period,
        $personal_number,
        $surname,
        $firstname,
        $othernames,
        $designation,
        $terms_of_service,
        $job_group,
        $ministry,
        $directorate,
        $division,
        $section_unit,
        $duty_station,
        $supervisor_name,
        $supervisor_designation,
        $teamwork,
        $communication,
        $productivity,
        $attendance,
        $comments
    );

    if($stmt->execute()){
        $success = "Appraisal submitted successfully!";
    } else {
        $success = "Error submitting appraisal!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Performance Appraisal</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
<div class="card">

<h2>Performance Appraisal Form</h2>

<?php if($success) echo "<p class='success'>$success</p>"; ?>

<form method="POST">

    <h3>Appraisal Period</h3>
    <input type="text" name="appraisal_period" required>

    <h3>Section 1: Employment Details</h3>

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

    <label>Directorate / Department / Division</label>
    <input type="text" name="directorate">

    <label>Section / Unit</label>
    <input type="text" name="section_unit">

    <label>Duty Station</label>
    <input type="text" name="duty_station">

    <label>Supervisor Name</label>
    <input type="text" name="supervisor_name">

    <label>Supervisor Designation</label>
    <input type="text" name="supervisor_designation">

    <h3>Section 2: Performance Ratings</h3>

    <label>Teamwork</label>
    <select name="teamwork">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>

    <label>Communication</label>
    <select name="communication">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>

    <label>Productivity</label>
    <select name="productivity">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>

    <label>Attendance</label>
    <select name="attendance">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>

    <label>Comments</label>
    <textarea name="comments"></textarea>

    <button type="submit" name="submit_appraisal">Submit Appraisal</button>

</form>

</div>
</div>

</body>
</html>