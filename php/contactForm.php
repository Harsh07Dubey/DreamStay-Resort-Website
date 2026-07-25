<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Sanitize inputs
  $name = htmlspecialchars(trim($_POST['name'] ?? ''));
  $email = htmlspecialchars(trim($_POST['email'] ?? ''));
  $message = htmlspecialchars(trim($_POST['message'] ?? ''));

  // Check all fields
  if ($name && $email && $message) {

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "<p style='color:red; text-align:center;'>❌ Invalid email address. Please try again.</p>";
      exit;
    }

    // Success message
    echo "
      <div style='color:green; text-align:center; font-family:Segoe UI;'>
        ✅ <strong>Message Sent Successfully!</strong><br><br>
        <b>Name:</b> $name <br>
        <b>Email:</b> $email <br><br>
        <b>Message:</b><br>
        <p style='max-width:500px; margin:10px auto; color:#333;'>$message</p>
        <hr style='width:60%; margin:20px auto; border:1px solid #ccc;'>
        <p>Thank you for contacting <strong>DreamStay Resort</strong>.<br>
        We will get back to you soon!</p>
        <a href='../index.html' style='color:#003366; text-decoration:none;'>← Back to Home</a>
      </div>
    ";

  } else {
    echo "<p style='color:red; text-align:center;'>❌ Please fill all fields before submitting.</p>";
  }
}
?>
