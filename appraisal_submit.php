<?php
session_start();
require_once "config.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO appraisals (
user_id, appraisal_period, personal_number, surname, firstname, othernames,
designation, terms_of_service, job_group, ministry, directorate, division,
section_unit, duty_station, supervisor_name, supervisor_designation,
teamwork, communication, productivity, attendance, comments
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

$stmt->bind_param(
"issssssssssssssssiiis",
$user_id,
$_SESSION['appraisal_period'],
$_SESSION['personal_number'],
$_SESSION['surname'],
$_SESSION['firstname'],
$_SESSION['othernames'],
$_SESSION['designation'],
$_SESSION['terms_of_service'],
$_SESSION['job_group'],
$_SESSION['ministry'],
$_SESSION['directorate'],
$_SESSION['division'],
$_SESSION['section_unit'],
$_SESSION['duty_station'],
$_SESSION['supervisor_name'],
$_SESSION['supervisor_designation'],
$_POST['teamwork'],
$_POST['communication'],
$_POST['productivity'],
$_POST['attendance'],
$_POST['comments']
);

$stmt->execute();

// clear session
session_unset();

header("Location: dashboard.php?success=appraisal");
exit();
?>