<!DOCTYPE html>
<html>
<head>
<title>Registration form</title>
<style>
body{
	//background-color: gray;
}
table{
	border-collapse:collapse;
	width: 60%;
	text-align: left;
	//margin: auto;
}
th,td{
	border: 1px solid #ccc;
	padding: 5px;
	text-align: left;
}
th{
	background-color: gold;
}
</style>
</head>
<body>
<h3>Online Application Form</h3>
<form action="insert.php"method="POST">
<label for="fname">First Name</label><br>
<input type="text"name="fname"required><br>
<label for="lname">Last Name</label><br>
<input type="text"name="lname"required><br>
<label for="email">Email</label><br>
<input type="email"name="email"required><br>
<label for="gender">Gender</label><br>
<input type="radio"id="female"name="gender"value="female">
<label for="female">Female</label><br>
<input type="radio"id="male"name="gender"value="male">
<label for="male">Male</label><br>
<br>
<input type="submit">

</form>
<br>
<?php
require_once('view.php');
?>
</body>
</html>