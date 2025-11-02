<?php
$host = "localhost"; // or your Hostinger server host
$user = "your_db_username";
$pass = "your_db_password";
$db   = "your_db_name";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Upload photo
$photo_path = "";
if (isset($_FILES["photo"])) {
  $target_dir = "uploads/";
  if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
  }
  $photo_path = $target_dir . basename($_FILES["photo"]["name"]);
  move_uploaded_file($_FILES["photo"]["tmp_name"], $photo_path);
}

// Sanitize and collect values
$name      = $_POST['name'];
$father    = $_POST['father'];
$aadhar    = $_POST['aadhar'];
$phone     = $_POST['phone'];
$gmail     = $_POST['gmail'];
$state     = $_POST['state'];
$district  = $_POST['district'];
$sport     = $_POST['sport'];
$paymentId = $_GET['payment_id']; // From Razorpay

$sql = "INSERT INTO player_registration 
(name, father, aadhar, photo, phone, gmail, state, district, sport, payment_id) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssss", $name, $father, $aadhar, $photo_path, $phone, $gmail, $state, $district, $sport, $paymentId);

if ($stmt->execute()) {
  echo "<h3>Registration successful!</h3>";
} else {
  echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
?>
