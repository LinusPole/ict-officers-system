<?php
require_once "config.php";
require_once "includes/auth.php";

$result = $conn->query("
SELECT lr.*, o.username 
FROM leave_requests lr
JOIN ict_officers o ON lr.user_id = o.id
ORDER BY lr.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Leave Requests</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>

<body class="p-4">

<h2>Leave Requests</h2>

<table class="table table-bordered">
<tr>
    <th>Staff</th>
    <th>Type</th>
    <th>Dates</th>
    <th>Reason</th>
    <th>Status</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['leave_type']; ?></td>
    <td><?php echo $row['start_date'] . " to " . $row['end_date']; ?></td>
    <td><?php echo $row['reason']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>