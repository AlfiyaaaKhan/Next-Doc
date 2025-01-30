<?php   
    define('DB_SERVER', 'localhost');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', '');
    define('DB_NAME', 'mydatabase');
    
    // Try connecting to the Database
    $conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    //Check the connection
    if($conn == false){
        die('Error: Cannot connect');
    }
    
    $username = $password = $confirm_password = $weight = $height = $dob = $email= $bloodgroup="";
    $username_err = $password_err = $confirm_password_err = $password_err2= $username_err2= "";
    
    if ($_SERVER['REQUEST_METHOD'] == "POST"){
            $sql = "SELECT id FROM users WHERE username= ?";
            $stmt = mysqli_prepare($conn, $sql);
    
            $email= trim($_POST['email']);
            $weight= trim($_POST['weight']);
            $height= trim($_POST['height']);
            $dob=trim($_POST['date']);
            $bloodgroup= trim($_POST['bloodgroup']);
    
    
        // Check if username is empty
        if(empty(trim($_POST["username"]))){
            $username_err= "Username cannot be blank";
        }
        else{
          $sql = "SELECT id FROM users WHERE username = ?";
          $stmt = mysqli_prepare($conn, $sql);
            
            if($stmt)
            {
                mysqli_stmt_bind_param($stmt, "s", $param_username);
    
                // Set the value of param username
                $param_username = trim($_POST['username']);
    
                // Try to execute this statement
                if(mysqli_stmt_execute($stmt)){
                    mysqli_stmt_store_result($stmt);
                    if(mysqli_stmt_num_rows($stmt) == 1)
                    {
                        $username_err2="This username is already taken";
                        // echo "This username is already taken"; 
                    }
                    else{
                        $username = trim($_POST['username']);
                    }
                }
                else{
                    echo "Something went wrong";
                }
            }
        }
    
        mysqli_stmt_close($stmt);
    
    
    // Check for password
    if(empty(trim($_POST['password']))){
        $password_err= "Password cannot be blank";
    }
    elseif(strlen(trim($_POST['password'])) < 5){
        $password_err2= "Password cannot be less than 5 characters";
        // echo "Password cannot be less than 5 characters";
      }   
    else{
        $password = trim($_POST['password']);
    }
    
    // Check for confirm password field
    if(trim($_POST['password']) !=  trim($_POST['confirm_password'])){
        $confirm_password_err= "Passwords should match";
        // echo "Password is not matching with confirm password";
    }
    
    
    // If there were no errors, go ahead and insert into the database
    if(empty($username_err) && empty($password_err) && empty($confirm_password_err) && empty($password_err2) && empty($username_err2))
    {
        $sql = "INSERT INTO users (username, password, email, bloodgroup, height, weight, dob ) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt)
        {
          
                  // Set these parameters
                  $param_username = $username;
                  $param_password = password_hash($password, PASSWORD_DEFAULT);
                  // $param_password =$password;
                  $param_email= $email;
                  $param_weight= $weight;
                  $param_height= $height;
                  $param_dob= $dob; 
                  $param_bloodgroup= $bloodgroup;
            mysqli_stmt_bind_param($stmt, "ssssiis", $param_username,$param_password,$param_email,$param_bloodgroup,$param_height,$param_weight,$param_dob);
    
            // Try to execute the query
            if (mysqli_stmt_execute($stmt))
            {
                header("location: login.php");
            }
            else{
                echo "Something went wrong... cannot redirect!";
            }
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
    }
    
    ?>


<!DOCTYPE html>
<html>
  <head>
    <title>Signup Page</title>
    <style>
      * {
        box-sizing: border-box;
    text-align: center;
      }
      
      body {
        font-family: Arial, sans-serif;
    margin-top: 20;
    padding: 0;
     }
    

/* body::before {
	      content: "";
	      position: absolute;
      	top: 0;
        position: fixed;
      	left: 0;
       	width: 100%;
	      height: 100%;
	      background-image: url('proj-image.jpg');
      	background-size: cover;
      	background-position: center center;
      	filter: blur(5px);
      	-webkit-filter: blur(5px);
      	z-index: -1;
        background-attachment: fixed;
        text-align:centre;
      } */

      
      h1 {
        text-align: center;
        margin-top: 50px;
        color: 
      }

     h4 {
      text-align:centre;
      margin:auto;
    }

    p{
      text-align;centre;
      margin: auto;
    }
    
      
      form {
    max-width: 620px;
    max-height: 5000px;
    margin: 50px auto;
    padding: 20px;
    background-color: #e1e1e1bd;
    border-radius: 5px;
    box-shadow: 0 8px 8px #ccc;
      }
      
      label {
        display: block;
        font-weight: bold;
        margin-top: 20px;
      }
      
      input[type="text"],
      input[type="email"],
      input[type="password"],
      input[type="date"],
      select {
        text-align:initial;
        width: 100%;
    padding: 10px 35px;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-top: 5px;
    margin-bottom: 20px;
    font-size: 16px;
      }
        
      input[type="number"],
      input[type="height"],
      select{ width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-top: 5px;
        margin-bottom: 20px;
        font-size: 16px;
      }
      
      button {
        background-color: #4CAF50;
    color: white;
    padding: 25px 40px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    margin: 0%;
    font-size: larger;
      }
      
      button:hover {
        background-color: #45a049;
      }
      
      .error {
        color: red;
        font-weight: bold;
      }

      
label {
    display: block;
    font-family: Arial, sans-serif;
    font-size: 1.2em;
    margin-bottom: 5px;
    text-align:initial;
  }
  
  /* Styles for the input fields */
  .dob-input {
    display: flex;
    align-items: center;
  }
  
  .dob-input label {
    margin-right: 20px;
  }
  
  .dob-input select {
    padding: 10px;
    border: none;
    border-radius: 3px;
    box-shadow: 0 0 3px rgba(0, 0, 0, 0.3);
    width: 100px;
    margin-right: 10px;
    font-family: inherit;
    font-size: inherit;
  }
  
  /* Styles for the select options */
  option {
    font-family: inherit;
    font-size: inherit;
  }
  
  /* Styles for the error message */
  .error.message {
    color: red;
    font-family: Arial, sans-serif;
    font-size: 0.8em;
    margin-top: 5px;
  }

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
      	filter: blur(5px);
      	-webkit-filter: blur(5px);
      	z-index: -1;
        background-attachment: fixed;
        text-align:centre;
        background-position: center center;
  }
  .container p{
    font-size: 14px;
    font:italic;
    font-weight: 10;
    text-align: initial;
    color: blue;

  }
  .container {
    background-color:   ; /* white with 50% opacity */
  padding: 0 650;
  border-radius: 10px;}
.container h1{
color: #45a049  
}

.container1 h4{
  color: blueviolet;
}

 .container1 p {
  color: green;
  
}


  </style>


  </head>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <img class="bg" src="proj-image2.jpg" alt="NextDoc">

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="#"><b>NextDoc.in</b></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNavDropdown">
  <ul class="navbar-nav">
      <!-- <li class="nav-item">
        <a class="nav-link" href="#">Home <span class="sr-only">(current)</span></a>
      </li> -->
      <li class="nav-item active">
        <a class="nav-link" href="register.php">Register</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="login.php">Login</a>
      </li>
      <!-- <li class="nav-item">
        <a class="nav-link" href="logout.php">Logout</a>
      </li> -->

      
     
    </ul>
  </div>
</nav>

  <div class="container1">
    <h4> Thank you for choosing e-doctor based website <b>NEXTDOC</b>, please signup your details so that we know you well</h4>
    <p>We'll try to serve our best to you fingertips</p>
    <hr>
  </div>
  <body>
    
    <div class="container"> 
      <form method="post" action="">
        <h1>Signup Page</h1>
        <hr> 
        <?php
        echo "<span style='color:red; text-align:center;'>$username_err2 . </span>";
        echo "<span style='color:red; text-align:center;'>$password_err2 . </span>";
        echo "<span style='color:red; text-align:center;'>$confirm_password_err.</span>";
        // define('DB_SERVER', 'localhost');
      // define('DB_USERNAME', 'root');
      // define('DB_PASSWORD', '');
      // define('DB_NAME', 'mydatabase');
      
      // // Try connecting to the Database
      // $conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
      
      // //Check the connection
      // if($conn == false){
      //     die('Error: Cannot connect');
      // }
      
      // $username = $password = $confirm_password = $weight = $height = $dob = $email= $bloodgroup="";
      // $username_err = $password_err = $confirm_password_err = "";
      
      // if ($_SERVER['REQUEST_METHOD'] == "POST"){
              // $sql = "SELECT id FROM users WHERE username= ?";
              // $stmt = mysqli_prepare($conn, $sql);
      
      //         $email= trim($_POST['email']);
      //         $weight= trim($_POST['weight']);
      //         $height= trim($_POST['height']);
      //         if (isset($_POST['date'])) {
      //           $dob=$_POST['date'];
      //         }
      //           $bloodgroup= trim($_POST['bloodgroup']);
      
      
      //     // Check if username is empty
      //     if(empty(trim($_POST["username"]))){
      //         $username_err= "Username cannot be blank";
      //     }
      //     else{
              
      //         if($stmt)
      //         {
      //             mysqli_stmt_bind_param($stmt, "s", $param_username);
      
      //             // Set the value of param username
      //             $param_username = trim($_POST['username']);
      
      //             // Try to execute this statement
                  // if(mysqli_stmt_execute($stmt)){
                  //     mysqli_stmt_store_result($stmt);
                      // if(mysqli_stmt_num_rows($stmt) == 1)
                      // {
                      //     $username_err="This username is already taken";
                      //     echo "<h6 style='color:red; text-align:center;'>This username is already taken</h6>"; 
                      // }
                    
                      // else{
      //                     $username = trim($_POST['username']);
      //                 }
      //             }
      //             else{
      //                 echo "<h6 style='color:red; text-align:center;'>Something went wrong</h6>";
      //             }
      //         }
      //     }
      
      //     mysqli_stmt_close($stmt);
      
      
      // Check for password
      // if(empty(trim($_POST['password']))){
      //     $password_err= "Password cannot be blank";
      // }
      // if (isset($_POST['password'])) {
      
      //   if(strlen(trim($_POST['password'])) < 5){
      //       $password_err= "Password cannot be less than 5 characters";
      //       echo "<span style='color:red; text-align:center;'><b>Password cannot be less than 5 characters</b></p>";
      //     }   
      // }
      // else{
      //     $password = trim($_POST['password']);
      // }
      
      // // Check for confirm password field
      // if(trim($_POST['password']) !=  trim($_POST['confirm_password'])){
      //     $password_err= "Passwords should match";
      //     echo "<p style='color:red; text-align:center;'><b>Password is not matching with confirm password</b></p>";
      // }
      
      
      // // If there were no errors, go ahead and insert into the database
      // if(empty($username_err) && empty($password_err) && empty($confirm_password_err))
      // {
      //     $sql = "INSERT INTO users (username, password, email, bloodgroup, height, weight, dob ) VALUES (?, ?, ?, ?, ?, ?, ?)";
      //     $stmt = mysqli_prepare($conn, $sql);
      //     if ($stmt)
      //     {
            
      //               // Set these parameters
      //               $param_username = $username;
      //               $param_password = password_hash($password, PASSWORD_DEFAULT);
      //               // $param_password =$password;
      //               $param_email= $email;
      //               $param_weight= $weight;
      //               $param_height= $height;
      //               $param_dob= $dob; 
      //               $param_bloodgroup= $bloodgroup;
      //         mysqli_stmt_bind_param($stmt, "ssssiii", $param_username,$param_password,$param_email,$param_bloodgroup,$param_height,$param_weight,$param_dob);
      
      //         // Try to execute the query
      //         if (mysqli_stmt_execute($stmt))
      //         {
      //             header("location:login.php");
      //         }
      //         else{
      //             echo "<p style='color:red; text-align:center;'><b>Something went wrong... cannot redirect!</b></p>";
      //         }
      //     }
      //     mysqli_stmt_close($stmt);
      // }
      // mysqli_close($conn);
      // }
      
      // ?>
     <br>
      <label for="name">Name :<p>(This will also be used as your username. Try unique)*</p></label>
      <input type="text" id="username" name="username" required>
      
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>
      
      <label for="bloodgroup">Blood Group:</label>
      <select id="bloodgroup" name="bloodgroup" required>
        <option value="">--Select--</option>
        <option value="A+">A+</option>
        <option value="A-">A-</option>
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
      </select>
      
      <label for="weight">Weight (in kg):</label>
      <input type="number" id="weight"  min="1" max="300" required>
      
      <label for="height">Height (in cm):</label>
      <input type="number" id="height" name="height" min="1" max="300" required>

        <label for="password">Password:</label>
		<input type="password" id="password" name="password" required>
		<label for="confirm-password">Confirm Password:</label>
		<input type="password" id="confirm_password" name="confirm_password" required>
		<label for="show-password" class="shpss">Show password</label>
		<input type="checkbox" id="show-password" onchange="togglePasswordVisibility()"><br>


	
    <script>function togglePasswordVisibility() {
      const passwordInput = document.getElementById('password');
			const confirmPasswordInput = document.getElementById('confirm_password');
			const showPasswordCheckbox = document.getElementById('show-password');
			if (showPasswordCheckbox.checked) {
				passwordInput.type = 'text';
				confirmPasswordInput.type = 'text';
			} else {
				passwordInput.type = 'password';
				confirmPasswordInput.type = 'password';
			}
      if (passwordInput.value !== confirmPasswordInput.value ) {
				errorMessage.innerText = 'Passwords do not match.';
				return false;
			} else {
				errorMessage.innerText = '';
				return true;
			}
		}
  </script>

<label>Choose your gender:</label>
<input type="radio" id="red" name="color" value="red" required>
<label for="red">Male</label>

<input type="radio" id="blue" name="color" value="blue" required>
<label for="blue">Female</label><br>
<input type="radio" id="blue" name="color" value="blue" required>
<label for="blue">rather not say</label><br>


<!-- 
		<label for="dob">Date of Birth:</label>
<div class="dob-input">
  <select name:"dob(DD)" id="day" >
    <option value="" selected disabled>Day</option>
    <script>
      for (var i = 1; i <= 31; i++) {
        document.write("<option value='" + i + "'>" + i + "</option>");
      }
    </script>
  </select>
  <select name="dob(MM)" id="month" >
    <option value="" selected disabled>Month</option>
    <script>
      var monthNames = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
      for (var i = 0; i < monthNames.length; i++) {
        document.write("<option value='" + (i + 1) + "'>" + monthNames[i] + "</option>");
      }
    </script>
  </select>
  <select name="dob(YYYY)" id="year">
    <option value="" selected disabled>Year</option>
    <script>
      var currentYear = new Date().getFullYear();
      for (var i = currentYear; i >= 1900; i--) {
        document.write("<option value='" + i + "'>" + i + "</option>");
      }
    </script>  -->
     
        <!-- <script>
             const form = document.querySelector('form');
          const submitBtn = document.querySelector('#submit-btn');
          
           form.addEventListener('input', ()) => {
            const name = form.elements['name'].value;
            const email = form.elements['email'].value;
            const password = form.elements['password'].value;
            const confirmPass = form.elements['confirm password'].value;
             if (name && email && password && confirmPass && (password === confirmPass)) {
              submitBtn.disabled = false;
            } else {
            submitBtn.disabled = true;
            }
        }
        </script>  -->

<label for="date" class="date">Date of Birth (DD/MM/YYYY)</label>
		<input type="date" id="date" name="date">
    <button type="submit" class="btn btn-primary">Sign in</button>
    <hr>
  
    </script> 
  </form> 
</div>


