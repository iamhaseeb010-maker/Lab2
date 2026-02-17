<?php
session_start();

if(!isset($_SESSION['email'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card dashboard">

<h2>Dashboard</h2>

<p><b>Name:</b><br><?php echo $_SESSION['name']; ?></p>
<p><b>Email:</b><br><?php echo $_SESSION['email']; ?></p>

<a class="logout" href="logout.php">Logout</a>

</div>

</body>
</html>

