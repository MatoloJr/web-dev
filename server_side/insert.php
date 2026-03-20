<html>
<head>
<title></title>
</head>
<body>
<?php
require_once('config.php');
if($_SERVER['REQUEST_METHOD']=='POST'){
	$fname = $_POST['fname'];
	$lname = $_POST['lname'];
	$email = $_POST['email'];
	$gender = $_POST['gender'];
	//insert data query
	$stmt = $conn->prepare("INSERT INTO users(fname,lname,email,gender)values
	(?,?,?,?)");
	//bind parameters
	$stmt->bind_param("ssss",$fname,$lname,$email,$gender);
	//execute the query
	if($stmt->execute()){
		echo "New Record inserted successfully!";
	}else{
		echo "Error ".$stmt->error;
	}
}
$conn->close();
?>
<br>
<a href="index.php"><button>Return Home</button></a>
<br>
<br>
<a href="view.php"><button>View User Data</button></a>
</body></html>
