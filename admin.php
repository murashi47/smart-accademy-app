<!DOCTYPE html>
<html lang="en">
<head>
<?php
    // session_start();
    // if (!isset($_SESSION['id'])|| $_SESSION['role'] !='admin') {
    //     header('location:form.php');
    //     exit();
    // }
    
    ?> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="shortcut icon" href="logo.png" type="image/x-icon">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="sidebar">
        <br>
        <span><img src="logo.png" alt=""  class="logo"></span>
        <br><br>
        <br><br><br><br>
        <div class="nav">
            <ul>
            <li><a href="admin.php" style="color: blue;">Home</a></li>
            <br>
                <li><a href="stud.php">Students</a></li>
                <br>
                <li><a href="">Teachers</a></li>
                <br>
                <li><a href="">Notifications</a></li>
                <br>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
    <div class="main">
        <h1>Admin Panel</h1>
    </div>
</body>
</html>