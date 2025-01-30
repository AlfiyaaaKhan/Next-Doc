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
    <title>Finding about your disease</title>
    <style>
      .bg{
        width: 100%;
    position: absolute;
    z-index: -1;
    /* opacity: 0.8; */
    top: 0%;
    left: 0%;
    position: fixed;
    background-size: cover;
      	background-position: center center;
      	/* filter: blur(1px); */
      	-webkit-filter: blur(5px);
      	z-index: -1;
        background-attachment: fixed;
        text-align:centre;
        background-position: center center;
      }
     
		.container {
			display: flex;
			flex-direction: column;
			align-items: center;
			margin-top: 20px;
		}
		.select-container {
			display: flex;
			flex-wrap: wrap;
			justify-content: center;
			margin-bottom: 10px;
		}
		.select-container select {
			margin-right: 5px;
		}
		.selected-options {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: center;
			margin-bottom: 20px;
		}
		.selected-option {
			display: flex;
			align-items: center;
			margin-right: 10px;
			margin-bottom: 10px;
			padding: 5px 10px;
			background-color: #f5f5f5;
			border-radius: 20px;
		}
		.selected-option span {
			margin-right: 5px;
		}
		.selected-option button {
			margin-left: 5px;
			padding: 0px 5px;
			background-color: #e74c3c;
			color: #fff;
			border: none;
			border-radius: 50%;
			cursor: pointer;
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
			margin-top: 7px;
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
	display:flex;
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
	.header2{
		background-color: #e1e1e1de;
		margin-bottom: 15px;
		margin-left:25px ;
		margin-right: 25px;
		background-color: #e1e1e1de;
		max-width: fit-content;
		border-radius: 10px;
		margin-top: 10px;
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
        <li class="nav-item active">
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
          
        
	<div class="header1" id="header1">
	 <h3> You must be having some kind of symptoms of the disease.</h3><br>
	<p> share your Symptoms by filling the form below or typing them in the box below it.</p>
</div>
	  <form  method="post" action="">
            <label for="options">select symptoms:</label><br>
			<select multiple id="options" class="options" name="options">
			<option value="">--Select all symptoms--</option>
			<option value="abdomen pain">abdomen pain</option>
				<option value="muscle pain">muscle pain</option>
				<option value="headache">headache</option>
				<option value="fatigue">fatigue</option>
				<option value="fever">fever</option>
				<option value="Chills">Chills</option>
				<option value="Rash with samll red dots">Rash with samll red dots</option>
				<option value="Malaise(lose of appetite)">Malaise(lose of appetite)</option>
				<option value="bloating">bloating</option>
				<option value="constipation">constipation</option>
				<option value="diarrhoea">diarrhoea</option>
			</select><br>
		<button id="submit-options">Submit</button>
	

	<!-- <script type="text/javascript">
		const options = document.getElementById('options');
		const addOption = document.getElementById('add-option');
		const selectedOptions = document.querySelector('.selected-options');
		const submitOptions = document.getElementById('submit-options');

		let selected = [];

		addOption.addEventListener('click', () => {
			const selectedOption = options.options[options.selectedIndex].value;
			if (selectedOption === '') {
				alert('Please select an option');
				return;
			}
			if (selected.includes(selectedOption)) {
				alert('Option already selected');
				return;
			}
			selected.push(selectedOption);
			const optionDiv = document.createElement('div');
			optionDiv.classList.add('selected-option');
			optionDiv.innerHTML = `<span>${selectedOption}</span><button class="remove-option">X</button>`;
			selectedOptions.appendChild(optionDiv);
			options.options[options.selectedIndex].disabled = true;
			options.selectedIndex = 0;
			selectedOptionDiv.innerHTML = selectedOptionDescription;
			updateListeners();
		});

		function updateListeners() {
			const removeOptionButtons = document.querySelectorAll('.remove-option');
			removeOptionButtons.forEach(button => {
				button.addEventListener('click', () => {
					const optionToRemove = button.parentNode.querySelector('span').textContent;
					selected.splice(selected.indexOf(optionToRemove), 1);
					button.parentNode.remove();
					options.options.namedItem(optionToRemove).disabled = false;
				});
			});
		} -->
</script>
	</form>
	<div class="header2" id="header2">
<?php
  // Connect to the MySQL database
  define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'disease');

// Try connecting to the Database
$conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

//Check the connection
if($conn == false){
  die('Error: Cannot connect');
}



  if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $city= trim($_POST['options']);
    $sql = "SELECT * FROM user_disease WHERE symptoms LIKE '%" . $city . "%'";
    $stmt = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($stmt) > 0) { echo "<table>";
		echo "<tr><th>|disease</th><th>|symptoms</th><th>|diagnose</th><th>|medication|</th></tr>";
		while($row = mysqli_fetch_assoc($stmt)) {
		  echo "<tr><td>"."|".$row["name"]."|"."</td><td>"."|".$row["symptoms"]."</td><td>"."|".$row["diagnose"]."|"."</td><td>".$row["medicines"]."</td></tr>";
		}
		echo "</table>";
	  }
	  else{
echo "No data found ";
echo "We are lack of data right now, we are working with doctors cosultant etc for your benefit share your review by clicking this. ";
echo '<a href="contactus.php">.Share your review please.</a>';
	  }
	}

  // Display the data in a tabular format
  
  mysqli_close($conn);

  ?>
  </div>

  </body>
</html>
