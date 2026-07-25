<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $password = htmlspecialchars(trim($_POST['password'] ?? ''));

    // === Field validation ===
    if ($name === "" || $email === "" || $password === "") {
        echo "<p style='color:red; text-align:center;'>❌ Please fill all fields before submitting.</p>";
        exit;
    }

    // === Email format validation ===
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p style='color:red; text-align:center;'>❌ Invalid email address format.</p>";
        exit;
    }

    // === Password strength check ===
    if (strlen($password) < 6) {
        echo "<p style='color:red; text-align:center;'>⚠️ Password must be at least 6 characters long.</p>";
        exit;
    }

    $file = 'users.json';
    $data = [];

    // Load existing user data
    if (file_exists($file)) {
        $json = file_get_contents($file);
        if ($json && !empty($json)) {
            $data = json_decode($json, true);
        }
    }

    // Check if email already exists
    foreach ($data as $user) {
        if (isset($user['email']) && strtolower($user['email']) === strtolower($email)) {
            echo "<p style='color:red; text-align:center;'>⚠️ Email already registered! Please <a href='../login.html' style='color:#003366;'>login here</a>.</p>";
            exit;
        }
    }

    // Save new user securely
    $newUser = [
        'name' => $name,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT)
    ];

    $data[] = $newUser;
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

    // Redirect after success
    header("refresh:3;url=../login.html");

    // Success message
    echo "
      <div style='color:green; text-align:center; font-family:Segoe UI;'>
        ✅ <strong>Signup Successful!</strong><br><br>
        Welcome, <b>$name</b> 🎉<br>
        Your account has been created successfully.<br><br>
        <a href='../login.html' style='color:#003366; text-decoration:none;'>→ Click here to Login</a>
      </div>
    ";
}
?>
