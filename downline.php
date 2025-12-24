<?php
require "auth.php";
require "../db.php";

$user_id = $_SESSION['user_id'];

// Current month income
$cm = date('F-Y');
$cur = $conn->query("SELECT SUM(amount) total FROM income 
                     WHERE user_id='$user_id' AND month='$cm'")
            ->fetch_assoc()['total'] ?? 0;

// Previous month
$pm = date('F-Y', strtotime('-1 month'));
$pre = $conn->query("SELECT SUM(amount) total FROM income 
                     WHERE user_id='$user_id' AND month='$pm'")
            ->fetch_assoc()['total'] ?? 0;

// User info
$user = $conn->query("SELECT level, kyc_status, id_status 
                      FROM users WHERE user_id='$user_id'")
             ->fetch_assoc();
?>

<h2>Welcome, <?=$_SESSION['name']?></h2>

<p><b>User ID:</b> <?=$user_id?></p>
<p><b>Level:</b> <?=$user['level']?></p>
<p><b>KYC Status:</b> <?=$user['kyc_status']?></p>
<p><b>ID Status:</b> <?=$user['id_status']?></p>

<hr>

<h3>Income</h3>
<p>Current Month: ₹<?=$cur?></p>
<p>Previous Month: ₹<?=$pre?></p>

<hr>

<nav>
<a href="dashboard.php">Home</a> |
<a href="downline.php">My Downline</a> |
<a href="kyc.php">KYC</a> |
<a href="activate_id.php">Activate ID</a> |
<a href="logout.php">Logout</a>
</nav>
