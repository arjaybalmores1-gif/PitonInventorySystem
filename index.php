<?php

include "conn.php";

// $sql = "INSERT INTO login (username,password) VALUES ('admin', 'root')";
// $data = $conn->query($sql);

// if ($data){
//     echo "User added successfully";}
session_start();
if(isset($_POST['login'])){

$name = ($_POST['name']);
$pass = ($_POST['pass']);
    
$sql = "SELECT * FROM login WHERE username = '$name' AND password = '$pass'";
$data = $conn->query($sql);

$_SESSION['user'] = $name;

   if($data->num_rows > 0) {
    header("Location: dashboard.php");
    exit();
} 
    else {
        echo '<script>alert("Invalid Username or Password");</script>';
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel = "stylesheet" href = "index.css">
</head>
<body>

<div class = "main">
    <img src="logo.png" alt="logo" width = 100px>

    <h2>Inventory Management System</h2>

    <div class="box">
        <div class="form_box">
            <h3>Login</h3>
            <form method = "POST" action="">
            <input type="text" name = "name" placeholder = "Name" required>
            <input type="password" name = "pass" placeholder = "Password" required>
            <button type = "submit" name = "login">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>