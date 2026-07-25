<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $password = htmlspecialchars(trim($_POST['password'] ?? ''));

    // Empty field check
    if ($email === "" || $password === "") {
        echo "<p style='color:red; text-align:center;'>❌ Please fill all fields before submitting.</p>";
        exit;
    }

    $file = 'users.json';
    if (!file_exists($file)) {
        echo "<p style='color:red; text-align:center;'>❌ No users found. Please <a href='../signup.html'>sign up</a>.</p>";
        exit;
    }

    $users = json_decode(file_get_contents($file), true);
    $found = false;

    foreach ($users as $user) {
        if ($user['email'] === $email && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['name'];
            $found = true;
            break;
        }
    }

    if ($found) {
        echo "
        <div style='text-align:center; color:green; font-family:Segoe UI;'>
            ✅ <strong>Login Successful!</strong><br><br>
            Welcome back, <b>{$_SESSION['user']}</b> 👋<br>
            You can now book your dream stay!<br><br>
            <a href='../index.html' style='color:#003366; text-decoration:none;'>← Go to Home</a>
        </div>
        ";
    } else {
        echo "<p style='color:red; text-align:center;'>❌ Invalid email or password.</p>";
    }
}
?>
