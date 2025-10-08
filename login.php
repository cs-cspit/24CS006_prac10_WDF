<?php
session_start();
if (!isset($_SESSION['username']) && !isset($_COOKIE['username'])) {
header("Location: login.html");
exit;
}
$username = isset($_SESSION['username']) ? $_SESSION['username'] : $_COOKIE['username'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
</head>
<body style="font-family:Arial;">
<h2>Welcome, <?php echo htmlspecialchars($username); ?> </h2>
<p>You are successfully logged in to Summerwear!</p>
<a href="logout.php">Logout</a>
</body>
</html>