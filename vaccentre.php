<?php

session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
  header("location: login.php");
}


?>


<!DOCTYPE html>
<html>
  <head>
    <title>Medicine investigation</title>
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
      button{
		color: white;
		background-color: #5bb336;
		padding: 10px;
		margin-top:10px ;
		border: 0px solid #ccc;
		border-radius: 5px;
   align-self: center

	}

      form {
	display:	;
    margin-left: 35%;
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
  .mapContaine{
    margin-left: 30%;
    padding: 20px;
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
    .header2{
      margin-left:40% ;
      padding: 15px;
      margin-top: 7px;
      margin-bottom: 7px;
      background-color: #e1e1e1de;
      max-width: fit-content;
      border-radius: 5px;
    }
    iframe{
      margin-left: 30%;
      margin-top:20px;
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
          <li class="nav-item ">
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
    <li class="nav-item">
        <a class="nav-link" href="yourprofile.php">Profile</a>
    </li> 
</ul>
<div class="navbar-collapse collapse">
    <ul class="navbar-nav ml-auto">
        <li class="nav-item active">
            <a class="nav-link" href="yourprofile.php" style="color:white;" > <img src="icons8-fraud-48.png"> <?php echo "Welcome ". $_SESSION['username']?></a>
        </li>
        </ul>
        </div>
        </nav>

       <div class="header2" id="header2">
        <button onclick="getLocation()">Get Location</button>
        
        <p id="demo"></p>
        
        <script>
          function getLocation() {
                if (navigator.geolocation) {
                  navigator.geolocation.getCurrentPosition(showPosition);
                } else {
                  document.getElementById("demo").innerHTML = "Geolocation is not supported by this browser.";
                }
              }
              
              function showPosition(position) {
              document.getElementById("demo").innerHTML = "Latitude: " + position.coords.latitude + 
      "<br>Longitude: " + position.coords.longitude;
    }
  </script>
  </div>
  <div class="header1" id="header1">
  <h3>To know the near by vaccination centre please select your city</h3>
  <p>as the google api is not being used and cannot fetch your details and use it to find the nearby location so please do the needings</p>
  </div>
  
  <form method="post" action="" id="cityForm" >
    <label for="city">Select City:</label><br>
    <select id="city" name="city" required>
      <option value="">--Select--</option>
      <option value="Byculla">Byculla</option>
      <option value="Dadar">Dadar</option>
    </select><br>
    <button type="submit" id="submit-options" value="submit" >Submit</button> 
  </form>
  <?php
  // Connect to the MySQL database
  define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'vacc_centre');

// Try connecting to the Database
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

//Check the connection
if($conn == false){
  die('Error: Cannot connect');
}

  if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $city= trim($_POST['city']);
    $sql = "SELECT * FROM vaccination_centers WHERE city='$city'";
    $stmt = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($stmt) > 0) {
      echo "<table>";
      echo "<tr><th>|Centre ID</th><th>|Centre Full Address</th><th>|Centre District</th><th>|Centre City|</th></tr>";
      while($row = mysqli_fetch_assoc($stmt)) {
        echo "<tr><td>"."|".$row["center_id"]."|"."</td><td>"."|".$row["address"]."</td><td>"."|".$row["district"]."|"."</td><td>".$row["city"]."</td><td>'<a href=". $row["link"].">".$row["link"]."</a>'</td></tr>";
         
        $link= $row["link"];
     
      }
      echo "</table>";
    } else {
      echo "No data found";
    }
  }
  
  // Display the data in a tabular format
  
  mysqli_close($conn);
  ?>
  <div class="mapContainer" id="mapContainer"></div>
  <script>
    const cityForm = document.getElementById("cityForm");
    const cityDropdown = document.getElementById("city");
    const mapContainer = document.getElementById("mapContainer");
  
    cityDropdown.addEventListener("change", function() {
     
      const selectedCity = this.value;
  
      if (selectedCity === "Byculla") {
        mapContainer.innerHTML = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241447.24553087694!2d72.56806568037192!3d18.99268199993144!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7ce5c810004ab%3A0x44cbe348c592be1a!2sBharat%20Ratna%20Dr.%20Babasaheb%20Ambedekar%20Memorial%20Hospital!5e0!3m2!1sen!2sin!4v1680792889295!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" id="map-container"></iframe>';
      } else if (selectedCity === "Dadar") {
        mapContainer.innerHTML = '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771742.665073736!2d71.6193960276106!3d19.27685575114431!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c6308d6a13b1%3A0x36db6259aa57abbd!2sMumbai%2C%20Maharashtra%2C%20India!5e0!3m2!1sen!2sus!4v1664732235158!5m2!1sen!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>';
      } else {
        mapContainer.innerHTML = ''; // Clear map container if no city is selected
      }
    });
  </script>
  
  <a href="" target="_blank"></a>
</form>
    