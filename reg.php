<html>
<head>
<title>Form</title>
<style>
.error {
    color: red;
    font-size: small;
}
</style>
</head>
<body>
<center>
<form method="POST">
<h1>Registration Form</h1>
<label for="name">Name:</label>
<input type="text" id="name" name="name" placeholder="Name"><br><br><br>
<label for="phone">Phone:</label>
<input type="tel" id="phone" name="phone"><br><br><br>
<label for="email">Email:</label>
<input type="email" id="email" name="email"><br><br><br>
<label for="address">Address:</label>
<textarea id="address" name="address"></textarea><br><br><br>
<label for="qf">Qualification:</label>
<select id="qf" name="qf">
<option value="">Select a Qualification</option>
<option value="B">Bachelor's degree</option>
<option value="M">Master's degree</option>
</select><br><br><br>
<label for="pass">Password:</label>
<input type="password" id="pass" name="pass"><br><br><br>
<label for="cpass">Confirm Password:</label>
<input type="password" id="cpass" name="cpass"><br><br><br>
<button type="submit">Register</button>
</form>
</center> 
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';
$qf = $_POST['qf'] ?? '';
$pass = $_POST['pass'] ?? '';
$cpass = $_POST['cpass'] ?? '';
$address = $_POST['address'] ?? '';
$errors = [];
if (empty($name)) {
$errors['name'] = "Name is required";
}
if (empty($phone)) {
$errors['phone'] = "Phone is required";
}
else if (!preg_match("/^[0-9]{10}$/", $phone)) {
$errors['phone'] = "Phone no. must be a valid 10 digit no";
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
$errors['email'] = "Valid email is required";
}
if (empty($qf)) {
$errors['qf'] = "Qualification is required";
}
if (empty($address)) {
$errors['address'] = "Address is required";
}
if (empty($pass) || empty($cpass)) {
$errors['pass'] = "Password is required";
}
else if ($pass != $cpass) {
$errors['cpass'] = "Passwords do not match";
}
else if (strlen($pass) < 8) {
$errors['pass'] = "Password must be at least 8 characters";
}
if (!empty($errors)) {
foreach ($errors as $field => $message) {
echo "<p class='error'>$message</p>";
}
}
else {
echo "<script>alert('Registration successful!');</script>";
}
}
?>
</body>
</html>
