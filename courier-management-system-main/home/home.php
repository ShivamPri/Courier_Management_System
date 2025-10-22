<?php

session_start();
if(isset($_SESSION['uid'])){
    echo "";
    }else{
    header('location: ../index.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <style>
        body
        {
        background-image:url('C:/xampp/htdocs/courier-management-system-main/images/45.png');
        background-repeat: no-repeat;
        background-size: cover;
        }
    </style>
</head>

   


<body>
    <?php include('header.php'); ?>
    <div align='center' style="font-weight: bold;font-family:'Times New Roman', Times, serif">
        <h2>Typhoon Courier Management Service</h2>
       <h3>The Fastest Courier Service of India</h3> <br><br><br><br><br><br><br><br><br>
    </div>

      <div align='center'>
        <h3>DBMS MINI PROJECT</h3>
        <h6>By Group SHAKALAKA</h6>
      </div>
    
</body>
</html>