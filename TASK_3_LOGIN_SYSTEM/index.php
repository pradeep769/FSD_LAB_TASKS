<!DOCTYPE html>
<html>
<head>
<title>Login System</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="login-box">

<h2>Login</h2>

<form action="login.php" method="POST" onsubmit="return validateForm()">

<input type="text" name="username" id="username" placeholder="Enter Username">

<div id="userError" class="error"></div>

<input type="password" name="password" id="password" placeholder="Enter Password">

<div id="passError" class="error"></div>

<button type="submit">Login</button>

</form>

</div>

<script src="script.js"></script>

</body>
</html>