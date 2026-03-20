<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("connect.php"); //connect to the database

    //get form data 
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple form of sanitization (you should use prepared statements in production)
    $username = $conn->real_escape_string($username);
    $password = $conn->real_escape_string($password);

    //insert into the db
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
    $conn->close();//close the connection
}
?>


<html>
<head>
<title>My first PHP Website</title>
</head>
<a href="index.php">Click here to go back &nbsp;</a><br/><br/>
<body>
<h2>Registration Page</h2>
<form action="register.php" method="POST">
Enter Username:&nbsp;<input type="text" name="username" required="required" /> <br/><br/><br/>
Enter password:&nbsp;<input type="password" name="password" required="required" /> <br/><br/><br/>
<input type="submit" value="Register"/>
</form> 
</body>
</html>
