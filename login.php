<?php
//This script will handle login
session_start();

// check if the user is already logged in
if(isset($_SESSION['username']))
{
    header("location: homepage2.php");
    exit;
}
require_once "config.php";

$username = $password = "";
$err = $err2= "";

 // if request method is post
if ($_SERVER['REQUEST_METHOD'] == "POST"){
  if(empty(trim($_POST['username'])) || empty(trim($_POST['password'])))
  {
    $err = "Please enter username + password";
  }
  else{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $password2 = password_hash($password,PASSWORD_DEFAULT);
  }
  

if(empty($err))
{
  $sql = "SELECT * FROM users WHERE username = ?";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "s", $param_username);
  $param_username = $username;
  
  // Try to execute this statement
  if(mysqli_stmt_execute($stmt)){
    mysqli_stmt_store_result($stmt);
    if(mysqli_stmt_num_rows($stmt) == 1)
    {
      mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password,$email, $bloodgroup, $height, $weight, $dob, $date_of_signup);
      
      if(mysqli_stmt_fetch($stmt))
      {
        if(password_verify($password, $hashed_password))
        {
          // this means the password is corrct. Allow user to login
          session_start();
          $_SESSION["username"] = $username;
          $_SESSION["id"] = $id;
          $_SESSION["email"] = $email;
          $_SESSION["bloodgroup"] = $bloodgroup;
          $_SESSION["height"] = $height;
          $_SESSION["weight"] = $weight;
          $_SESSION["dob"] = $dob;
          $_SESSION["dateofs"] = $date_of_signup;
          $_SESSION["password"] = $password;
          $_SESSION["loggedin"] = true;
          
          //Redirect user to welcome page
          header("location: homepage2.php");
          
        }
        else {
          $err="INCOERRECT password";
        }
      }
      
    }else{
      $err2="Incorrect username or password. Try registering if you are a new user.";
  }
}
}    
} 

?>  

<!DOCTYPE html>
<html>
  <head>
    <title>Login page</title>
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
    box-shadow: 0 0 5px #ccc;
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

  .reference{
    text-align: center;
    color: blue;
    text-decoration: underline;
  }
  
  .reference:hover {
    color: red;
  }


  
  
    </style>
    </head>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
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
        <li class="nav-item">
          <a class="nav-link" href="register.php">Register</a>
        </li>
        <li class="nav-item active">
          <a class="nav-link" href="login.php">Login</a>
        </li>
        <!-- <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li> -->

        
        
      </ul>
    </div>
  </nav>
  <img class="bg" src="proj-image2.jpg" alt="NextDoc">
  <div class="container"> 
      <form method="post" action="">
      <h1>Login</h1>
      <hr>
      <?php
      echo "<span style='color:red; text-align:center;'>$err.</span>";
      echo "<span style='color:red; text-align:center;'>$err2.</span>";
//  // if request method is post
// if ($_SERVER['REQUEST_METHOD'] == "POST"){
//   if(empty(trim($_POST['username'])) || empty(trim($_POST['password'])))
//   {
//     $err = "Please enter username + password";
//   }
//   else{
//     $username = trim($_POST['username']);
//     $password = trim($_POST['password']);
//     $password2 = password_hash($password,PASSWORD_DEFAULT);
//   }
  

// if(empty($err))
// {
//   $sql = "SELECT id, username, password FROM users WHERE username = ?";
//   $stmt = mysqli_prepare($conn, $sql);
//   mysqli_stmt_bind_param($stmt, "s", $param_username);
//   $param_username = $username;
  
  
//   // Try to execute this statement
//   if(mysqli_stmt_execute($stmt)){
//     mysqli_stmt_store_result($stmt);
//     if(mysqli_stmt_num_rows($stmt) == 1)
//     {
//       mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
      
//       if(mysqli_stmt_fetch($stmt))
//       {
//         if(password_verify($password, $hashed_password))
//         {
//           // this means the password is corrct. Allow user to login
//           session_start();
//           $_SESSION["username"] = $username;
//           $_SESSION["id"] = $id;
//           $_SESSION["loggedin"] = true;
          
//           //Redirect user to welcome page
//           header("location: homepage..php");
          
//         }
//         else {
//           echo "<h6 style='color:red; text-align:center;'>INCOERRECT password <h6> ";
//           // echo $password;
//         }
//       }
      
//     }else {
//       echo "<h6 style='color:red; text-align:center;'> Incorrect username or password. Try registering if you are a new user.<h6>";
//     }
//   }
// }    
// } 
?>
<br>

      <label for="name">Username</label>
      <input type="text" id="username" name="username" required>
      
      
        <label for="password">Password:</label>
		<input type="password" id="password" name="password" required>

		<label for="show-password" class="shpss">Show password</label>
		<input type="checkbox" id="show-password" onchange="togglePasswordVisibility()"><br>


	
    <script>function togglePasswordVisibility() {
      const passwordInput = document.getElementById('password');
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

        
        <button type="submit" class="btn btn-primary">login</button><br>
        <label class="refer">Visiting first time, Allow us to know you.</label><br>
        <a href="register.php" class="reference">Register here </a><br>
      </script> 
    </form> 
  </div>



