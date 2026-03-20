<html>
<head>
<title>User Data</title>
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
<?php
require_once('config.php');
//SQL Query to fetch data from db
$sql = "SELECT fname,lname,email,gender FROM users";
$results = $conn->query($sql);
if($results->num_rows > 0){
	echo "<table>";
	echo "<tr><th>First Name</th><th>Last Name</th><th>Email</th><th>Gender</th></tr>";
	//Display Data
	while($row =$results->fetch_assoc()){
		echo "<tr>";
		echo "<td>".htmlspecialchars($row['fname'])."</td>";
		echo "<td>".htmlspecialchars($row['lname'])."</td>";
		echo "<td>".htmlspecialchars($row['email'])."</td>";
		echo "<td>".htmlspecialchars($row['gender'])."</td>";
		echo "</tr>";
	}
	echo "</table>";
}else{
	echo "<p style='text-align:center;'>No User Data found</p>";
}

?>
<br>
<a href="index.php"><button>Return Home</button></a>
</body>
</html>