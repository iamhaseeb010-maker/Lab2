<!DOCTYPE html>
<html>
<head>
<title>Signup</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
<h2>Create Account</h2>

<form action="save_user.php" method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Sign Up</button>
</form>

<p>Already have account?<br>
<a href="login.php">Login Here</a></p>

</div>

</body>
</html>

