<?php
require_once "config.php";
require_once "includes/auth.php";

$result = $conn->query("
SELECT a.*, o.username 
FROM appraisals a
JOIN ict_officers o ON a.user_id = o.id
ORDER BY a.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Appraisals</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
</head>

<body class="p-4">

<h2>Appraisal Reports</h2>

<table class="table table-bordered">
<tr>
    <th>Staff</th>
    <th>Period</th>
    <th>Designation</th>
    <th>Supervisor</th>
    <th>Comments</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['username']; ?></td>
    <td><?php echo $row['appraisal_period']; ?></td>
    <td><?php echo $row['designation']; ?></td>
    <td><?php echo $row['supervisor_name']; ?></td>
    <td><?php echo $row['comments']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
