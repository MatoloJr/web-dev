<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "web2";
//Create DB Connection
$conn = new mysqli($host,$username,$password,$dbname);
//Establish/check db connection
if($conn->connect_error){
	die("Connection Failed ".$conn->connect_error);
}else{
	//echo "Database connected successfully!";
}
?>