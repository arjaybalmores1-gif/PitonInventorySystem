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
    <!-- <link rel = "stylesheet" href = "index.css"> -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class = "bg-gradient-to-r from-blue-500 to-yellow-100">

<div class = "flex">

    <div class = "flex justify-center items-center h-screen">
        <img class = "w-[600px] h=[600px] m-20 mr-5" src="logo.png" alt="logo" >

        <main>
            <div class>
                <h1 class = "flex justify-center items-center text-4xl font-sans font-black">Piton Inventory Management System</h1>
                <div class = "relative left-[150px] w-50">
                    <h3 class = "font-bold text-2xl mt-10 mb-10 font-sans">Login</h3>
                    <form class="flex flex-col gap-4" method = "POST" action="">
                        <input class = "text-lg p-1 border-2 rounded w-[300px]" type="text" name = "name" placeholder = "Userame" required>
                        
                        <input class = "text-lg p-1 border-2 rounded w-[300px]" id = "passwordField" type="password" name = "pass" placeholder = "Password" required>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" id="showPass" onclick="togglePassword()" 
                                class="w-4 h-4 cursor-pointer accent-blue-500">
                                <label for="showPass" class="text-sm font-sans text-gray-600 cursor-pointer select-none">
                                Show Password
                                </label>
                            </div>
                        <button class = "bg-blue-500 hover:bg-blue-600 h-10 w-[300px] rounded" type = "submit" name = "login">Login</button>
                    </form>
                </div>
            </div>            
        </main>  
    </div>
</div>

<script>
  function togglePassword() {
    const passwordField = document.getElementById("passwordField");
    const checkbox = document.getElementById("showPass");
    
    // Kapag naka-check, gawing "text" ang type; kapag hindi, balik sa "password"
    if (checkbox.checked) {
      passwordField.type = "text";
    } else {
      passwordField.type = "password";
    }
  }
</script>
</body>
</html>