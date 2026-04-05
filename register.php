<?php
include 'config.php';
$message = "";

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $message = "Email already exists!";
    } else {
        $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
        if (mysqli_query($conn, $query)) {
            echo "<script>
                alert('Account successfully created!');
                window.location.href='login.php';
              </script>";
            exit();
        } else {
            $message = "Registration failed!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Join StudyLearn</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #4a90e2; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .auth-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); width: 350px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #4a90e2; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; }
        .msg { color: red; font-size: 14px; text-align: center; }
    </style>
</head>
<body>
    <div class="auth-card">
        <h2 align="center">Create Account</h2>
        <p align="center" style="color: #666;">Join StudyLearn Today</p>
        <p class="msg"><?php echo $message; ?></p>
        <form method="POST">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <button type="submit" name="register">Sign Up</button>
            <p align="center">Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
</body>
</html>
