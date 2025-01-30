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
		h3 {
    font-size: 1.75rem;
    text-align: center;
    color: #5bb336;
  }

 .header1 p {
    margin-top: 0;
    text-align: center;
    color: #5ebbca;
}

label {
    font-size: 18px;
    color: #fff;
    padding: 5px;
    background-color: #38b6ff;
    border-radius: 5px;
}
input{
		color: white;
		background-color: #5bb336;
		padding: 10px;
		margin-top:10px ;
		border: 0px solid #ccc;
		border-radius: 5px;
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
    <div class="header1" id="header1">
<h3>Wondering what you're intaking is actually correct for your disease</h3>
<p>noticed sometimes you take a medicine for several days , still the issues isn't resolved<br>
  probable reason that the medicine isnt for that disease. <br> ever wonder that you are meds must be for multipurposes not only for one diagnose<br>
  well you can give it a try here by just mentoning the chemical name for the medicine and we will tell you what speciality of it is.<p>
      </div>
  <div class="answercont" >
  <form method="post" action="">
  <label for="description">Please Write a chemical name here:</label> <p>(try writing a correct spelling for it.)</p><br>
  <textarea id="description" name="description" rows="4" cols="50"></textarea><br>
  <input type="submit" value="Submit">
</form>
    </div>

    <?php
  // Connect to the MySQL database
  define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'medicines');

// Try connecting to the Database
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

//Check the connection
if($conn == false){
  die('Error: Cannot connect');
}

  if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $city= trim($_POST['description']);
    $sql = "SELECT * FROM user_meds WHERE name='$city'";
    $stmt = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($stmt) > 0) {
      echo "<table>";
      echo "<tr><th>|medicine name</th><th>|Medicine uses </th><th>|medicine speciality</th><th>";
      while($row = mysqli_fetch_assoc($stmt)) {
        echo "<tr><td>"."|".$row["name"]."|"."</td><td>"."|".$row["Use"]."</td><td>"."|".$row["speciality"]."|"."</td><td>";
      }
      echo "</table>";
    } else {
      echo "No data found";
    }
  }
  
  // Display the data in a tabular format
  
  mysqli_close($conn);

  ?>