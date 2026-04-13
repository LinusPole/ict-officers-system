<?php
include "config.php";

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO ict_officers (username, email, password)
            VALUES ('$username', '$email', '$password')";

    if($conn->query($sql)){
        $success = "Account created successfully!";
    } else {
        $error = "Error creating account!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<div class="card">

<h2>Create Account 🚀</h2>

<?php if(isset($success)) echo "<p style='color:green;'>$success</p>"; ?>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="register">Register</button>

<p class="switch">
Already have an account? <a href="login.php">Login</a>
</p>

</form>
</div>
</div>

</body>
</html>