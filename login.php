<?php
session_start();
require_once "config.php";

$error = "";
$success = "";

// Show success message after password reset
if(isset($_GET['reset']) && $_GET['reset'] == "success"){
    $success = "Password reset instructions sent successfully. Please login.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($email) || empty($password)){
        $error = "All fields are required!";
    } else {

        $stmt = $conn->prepare("SELECT id, username, password, role FROM ict_officers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows === 1){
            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password'])){

                session_regenerate_id(true);

                // SESSION DATA
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // ============================
                // ROLE-BASED REDIRECTION
                // ============================
                if($user['role'] === 'admin'){
                    header("Location: admin_panel.php");
                    exit();
                } else {
                    header("Location: dashboard.php");
                    exit();
                }

            } else {
                $error = "Invalid email or password!";
            }

        } else {
            $error = "Invalid email or password!";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ICT Officers Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Welcome Back 👋</h2>
        <p class="subtitle">ICT Officers Management System</p>

        <?php if(!empty($success)) { ?>
            <p class="success"><?php echo $success; ?></p>
        <?php } ?>

        <?php if(!empty($error)) { ?>
            <p class="error"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST" autocomplete="off">

            <input type="email" name="email" placeholder="Email Address" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Login</button>

            <div class="links">
                <a href="forgot_password.php">Forgot Password?</a>
            </div>

            <p class="switch">
                Don't have an account?
                <a href="register.php">Register</a>
            </p>

        </form>
    </div>
</div>

</body>
</html>