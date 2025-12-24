<?php
session_start();
$conn = new mysqli("localhost", "root", "", "my_database");

if ($conn->connect_error) {
  die("Database connection failed");
}

$login_id = $_POST['login_id'];
$password = $_POST['password'];

// Email OR User ID se login
$sql = "SELECT * FROM users WHERE email='$login_id' OR user_id='$login_id'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
  $user = $result->fetch_assoc();

  if (password_verify($password, $user['password'])) {
    // ✅ Session create
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['name'] = $user['name'];
session_start();

$_SESSION['user_id'] = $user['user_id'];

header("Location: user/dashboard.php");
exit;


  } else {
    echo "Wrong Password";
  }
} else {
  echo "User not found";
}

$conn->close();
?>
