<?php

session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
  header("location: login.php");
}





?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .bg{
      width: 100%;
  position: absolute;
  z-index: -1;
  /* opacity: 0.6; */
  top: 0%;
  left: 0%;
  position: fixed;
  background-size: cover;
        background-position: center center;
        /* filter: blur(5px); */
        -webkit-filter: blur(5px);
        z-index: -1;
      background-attachment: fixed;
      text-align:centre;
      background-position: center center;
    }
    .navbar-brand
    {
      text-decoration: underline;
      color: white;
      font-size: 52px;
      padding: 15px;
    }
    .container1{
      
      float: left;
      box-sizing: border-box;
      border: 1px solid #ccc;
      background-color: #e1e1e1bd;
      border-radius: 5px;
      max-width: 500px;
      max-height: 300px;
      box-shadow:13px 16px 20px 0px #ccc;
      margin-top: 50px;
      margin-left: 50px;
    }
    .container1:hover{
      background-color: #a9e09abd;
    }
    .container1 img{
      max-height: 250px;
      max-width: 250px;
      margin-left: 5px;
    }

    .container2{
      box-sizing: border-box;
      border: 1px solid #ccc;
      background-color: #e1e1e1bd;
      border-radius: 5px;
      max-width: 500px;
      max-height: 300px;
      box-shadow:13px 16px 20px 0px #ccc;
      margin-top: 60px;
      margin-left: 280px;
    }
    .container2:hover{
      background-color: #a9e09abd;
    }
    .container2 img{
      max-height: 250px;
      max-width: 250px;
      margin-left: 5px;
    }
    .containers{
      display: flex;
      
    }
    .containers2{
      display: flex;
      margin-top: 50px;
      margin-left: 50px;
    }
    .container3{
      
      float: left;
      box-sizing: border-box;
      border: 1px solid #ccc;
      background-color: #e1e1e1bd;
      border-radius: 5px;
      max-width: 500px;
      max-height: 300px;
      box-shadow:13px 16px 20px 0px #ccc;
      margin-top: 50px;
      margin-left: 50px;
    }
    .container3:hover{
      background-color: #a9e09abd;
    }
    .container3 img{
      max-height: 250px;
      max-width: 250px;
      margin-left: 5px;
    }

    .container4{
      
      float: left;
      box-sizing: border-box;
      border: 1px solid #ccc;
      background-color: #e1e1e1bd;
      border-radius: 5px;
      max-width: 500px;
      max-height: 300px;
      box-shadow:13px 16px 20px 0px #ccc;
      margin-top: 50px;
      margin-left: 280px;
    }
    .container4:hover{
      background-color: #a9e09abd;
    }
    .container4 img{
      max-height: 250px;
      max-width: 250px;
      margin-left: 5px;
    }
    .userprofile{   opacity: 0.5px;
    max-width: 620px;
    max-height: 500spx;
    margin: 50px auto;
    padding: 2px;
    background-color: #e1e1e1bd;
    border-radius: 5px;
    box-shadow: 0 0 5px #ccc;
    }

   .userprofile img{
   font-size: 100px;
    padding-left: 50%;
    padding-bottom: 12px;
   }
   .userprofile h3{
    padding-left:20px ;
   }
   </style>
  </head>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <img class="bg" src="proj-image2.jpg" alt="NextDoc">
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <a class="navbar-brand" href=""><b>NextDoc.in</b></a>
      
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNavDropdown">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="homepage2.php">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="logout.php">Logout</a>
      </li>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="contactus.php">Contact/About us</a>
    </li>
  </li>
      <li class="nav-item active">
        <a class="nav-link" href="logout.php">Your Profile</a>
      </li>
    </ul>
    <div class="navbar-collapse collapse">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item active">
          <a class="nav-link" href="#"> <img src="icons8-fraud-48.png"> <?php echo "Welcome ". $_SESSION['username']?></a>
        </li>
        
        
    </ul>
  </div>
</nav>
<div class="userprofile">
  <hr>
  
  <img class="profile" src="icons8-fraud-48.png" alt="Your profile image"><hr>
  
  <h3> username : <?php echo $_SESSION['username'];?> </h3>
  <h3> email : <?php echo $_SESSION['email'];?>  </h3>
  <h3> height : <?php echo $_SESSION['height'];?> cm </h3>
  <h3> weight : <?php echo $_SESSION['weight'];?> kg </h3>
  <h3> date of birth : <?php echo $_SESSION['dob'];?>  </h3><hr>
  <h3> </h3>
  
  <button type="logout" id="logout" class="logout" onclick="">logout</button>
  <style>
     .logout
    {
      margin: auto 47%;
      margin-top: 10px;
      margin-bottom: 10px;
      background-color: #4CAF50;
      color: white;
      border-radius: 5px;
      font-size: medium;
     }
    .logout:hover{
      background-color: #45a049;
    }
    </style>
  <script>
    document.getElementById("logout").addEventListener("click", function() {
      window.location.href = "logout.php";})
      </script>
  </div>
  </html>