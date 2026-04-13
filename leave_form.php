<?php
require_once "config.php";
require_once "includes/auth.php";

$success = "";
$error = "";

if(isset($_POST['submit_leave'])){

    $user_id = $_SESSION['user_id'];
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $reason = $_POST['reason'];

    $stmt = $conn->prepare("INSERT INTO leave_requests (user_id, leave_type, start_date, end_date, reason) VALUES (?,?,?,?,?)");
    $stmt->bind_param("issss",$user_id,$leave_type,$start_date,$end_date,$reason);

    if($stmt->execute()){
        $success = "Leave request submitted successfully!";
    }else{
        $error = "Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Leave Request</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<h2>Leave Request Form</h2>

<?php if($success) echo "<p class='success'>$success</p>"; ?>
<?php if($error) echo "<p class='error'>$error</p>"; ?>

<form method="POST">

<label>Leave Type</label>
<select name="leave_type" required>
<option value="">Select</option>
<option>Annual Leave</option>
<option>Sick Leave</option>
<option>Maternity Leave</option>
<option>Emergency Leave</option>
</select>

<label>Start Date</label>
<input type="date" name="start_date" required>

<label>End Date</label>
<input type="date" name="end_date" required>

<label>Reason</label>
<textarea name="reason" required></textarea>

<button type="submit" name="submit_leave">Submit Leave</button>

</form>

</div>
</div>

</body>
</html>