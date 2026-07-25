<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Sanitize inputs
  $name = htmlspecialchars(trim($_POST['name'] ?? ''));
  $email = htmlspecialchars(trim($_POST['email'] ?? ''));
  $checkin = htmlspecialchars(trim($_POST['checkin'] ?? ''));
  $checkout = htmlspecialchars(trim($_POST['checkout'] ?? ''));
  $guests = htmlspecialchars(trim($_POST['guests'] ?? ''));
  $roomType = htmlspecialchars(trim($_POST['roomType'] ?? ''));

  // Check if all fields are filled
  if ($name && $email && $checkin && $checkout && $guests && $roomType) {

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "<p style='color:red; text-align:center;'>❌ Invalid email address. Please try again.</p>";
      exit;
    }

    // Validate guest count
    if ($guests < 1 || $guests > 10) {
      echo "<p style='color:red; text-align:center;'>❌ Number of guests must be between 1 and 10.</p>";
      exit;
    }

    // Validate date logic
    if (strtotime($checkout) <= strtotime($checkin)) {
      echo "<p style='color:red; text-align:center;'>❌ Check-out date must be after check-in date.</p>";
      exit;
    }

    // ===== Save Data to bookings.json =====
    $file = 'bookings.json';
    $data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

    $data[] = [
      'name' => $name,
      'email' => $email,
      'checkin' => $checkin,
      'checkout' => $checkout,
      'guests' => $guests,
      'roomType' => $roomType,
      'time' => date('Y-m-d H:i:s')
    ];

    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));

    // ===== Success message =====
    echo "
      <div style='color:green; text-align:center; font-family:Segoe UI;'>
        <h2>☑️ Booking Successful!</h2>
        <b>Name:</b> $name <br>
        <b>Email:</b> $email <br>
        <b>Room Type:</b> $roomType <br>
        <b>Guests:</b> $guests <br>
        <b>Check-in:</b> $checkin <br>
        <b>Check-out:</b> $checkout <br><br>
        Thank you for choosing <strong>DreamStay Resort</strong>!<br>
        <a href='../index.html' style='color:#003366; text-decoration:none;'>← Go back to Home</a>
      </div>
    ";

  } else {
    echo "<p style='color:red; text-align:center;'>❌ Please fill all fields correctly.</p>";
  }
}
?>
