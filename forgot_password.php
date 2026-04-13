<?php
require_once "config.php";

$message = "";
$error = "";

if(isset($_POST['reset'])){

    $email = trim($_POST['email']);

    if(empty($email)){
        $error = "Please enter your email";
    } else {

        $stmt = $conn->prepare("SELECT id FROM ict_officers WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){

            // In real system you would send email here

            header("Location: login.php?reset=success");
            exit();

        } else {
            $error = "Email not found!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Forgot Password</h2>
        <p class="subtitle">Enter your email to reset password</p>

        <?php if(!empty($error)) { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST">

            <input type="email" name="email" placeholder="Email Address" required>

            <button type="submit" name="reset">Reset Password</button>

            <p class="switch">
                Remember your password?
                <a href="login.php">Login</a>
            </p>

        </form>
    </div>
</div>

</body>
</html>