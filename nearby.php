<?php

session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
  header("location: login.htm");
}


?>


<!DOCTYPE html>
<html>
<head>
  <title>Map Location</title>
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
      iframe{
        margin-left: 30%;
      }
      .header2{
		background-color: #e1e1e1de;
		margin-bottom: 15px;
		margin-left:25px ;
		margin-right: 25px;
		background-color: #e1e1e1de;
		max-width: fit-content;
		border-radius: 10px;
		margin-top: 10px;
    padding: 5px;
	}
  h3 {
    font-size: 1.75rem;
    text-align: center;
    color: #5bb336;
  }

  p {
    margin-top: 0;
    text-align: center;
    color: #5ebbca;
}
form {
	display:	;
    margin-left: 40%;
    margin-top: 75px;
    background-color: #cae8ece0;
    max-width: fit-content;
    padding: 30px;
    border-radius: 10px;
}

	label {
    font-size: 18px;
    color: #fff;
    padding: 5px;
    background-color: #38b6ff;
    border-radius: 5px;
}
	select{
		padding: 15px;
		margin-bottom: 15px;
	
	}

	button{
		color: white;
		background-color: #5bb336;
		padding: 10px;
		margin-top:10px ;
		border: 0px solid #ccc;
		border-radius: 5px;
    margin-left: 30%;

	}
  .header1{
			border: px solid #ccc;
			border-color: black;
			border-radius: 5px;
			max-width: 700px;
			margin-left: 25% ;
			background-color: #e1e1e1de;
			padding: 15px;
			margin-bottom: 15px;
		}



    </style>
</head>
<body>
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
        <li class="nav-item active">
          <a class="nav-link" href="homepage2.htm">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.htm">Logout</a>
        </li>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contactus.htm">Contact/About us</a>
        </li>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="yourprofile.htm">Profile</a>
        </li> 
    </ul>
        <div class="navbar-collapse collapse">
  <ul class="navbar-nav ml-auto">
  <li class="nav-item active">
  <a class="nav-link" href="yourprofile.htm" style="color:white;" > <img src="icons8-fraud-48.png"> <?php echo "Welcome ". $_SESSION['username']?></a>
      </li>
        
        
      </ul>
    </div>
  </nav>

  <script>
    function getLocation() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showMap);
      } else {
        alert("Geolocation is not supported by this browser.");
      }
    }
    
    function showMap(position) {
      var lat = position.coords.latitude;
      var long = position.coords.longitude;
      var mapUrl = "https://www.google.com/maps?q=" + lat + "," + long + "&output=embed";
      document.getElementById("map").src = mapUrl;
    }
  </script>
</head>
<body>
  <div class="header1" id="header1">
  <h1>Do you want to share your location?</h1>
  <button onclick="getLocation()">Yes</button><br>
</div>
<form method="post" action="" id="cityForm" >
    <label for="city">Select disease area in your body:</label><br>
    <select id="city" name="city" required>
      <option value="">--Select--</option>
      <option value="heart ">heart </option>
      <option value="bone">bone</option>
      <option value="abdomen">stomach, intestine</option>
    </select><br>
    <button type="submit" id="submit-options" value="submit" >Submit</button> 
  </form>
  <br><br>
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241447.24553087694!2d72.56806568037192!3d18.99268199993144!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7ce5c810004ab%3A0x44cbe348c592be1a!2sBharat%20Ratna%20Dr.%20Babasaheb%20Ambedekar%20Memorial%20Hospital!5e0!3m2!1sen!2sin!4v1680792889295!5m2!1sen!2sin" id="map" width="600" height="450" frameborder="0" style="border:0;" allowfullscreen=""></iframe>
    <div class="header2" id="header2">
    <?php
  // Connect to the MySQL database
  define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'conslt');

// Try connecting to the Database
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

//Check the connection
if($conn == false){
  die('Error: Cannot connect');
}



  if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $city= trim($_POST['city']);
    $sql = "SELECT * FROM specialists WHERE Specialfor LIKE '%" . $city . "%'";
    $stmt = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($stmt) > 0) { echo "<table>";
		echo "<tr><th>|Specialists for</th><th>|Address</th><th>|Map/location link</th></tr>";
		while($row = mysqli_fetch_assoc($stmt)) {
		  echo "<tr><td>"."|".$row["Specialfor"]."|"."</td><td>"."|".$row["address"]."</td><td>'|<a href=". $row["link"].">".$row["link"]."</a>'</td></tr>";
		}
		echo "</table>";
	  }
	  else{
echo "No data found ";
echo "We are lack of data right now, we are working with doctors cosultant etc for your benefit share your review by clicking this. ";
echo '<a href="contactus.htm">.Share your review please.</a>';
	  }
	}
  ?>
</div>
  </body>
</html>
