<?php

session_start();

if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !==true)
{
  header("location: login.php");
}

?>

<?php   
    define('DB_SERVER', 'localhost');
    define('DB_USERNAME', 'root');
    define('DB_PASSWORD', '');
    define('DB_NAME', 'userq');
    
    // Try connecting to the Database
    $conn = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
    
    //Check the connection
    if($conn == false){
        die('Error: Cannot connect');
    }
    
    $name =  $email= $subject=$message="";
    
    
    if ($_SERVER['REQUEST_METHOD'] == "POST"){
            // $sql = "SELECT id FROM user_feedback WHERE username= ?";
            // $stmt = mysqli_prepare($conn, $sql);
    
            $name= trim($_POST['name']);
            $email= trim($_POST['email']);
            $subject= trim($_POST['subject']);
            $message=trim($_POST['message']);
            
    
    $sql = "INSERT INTO user_feedback (userid,name, email,subject,message ) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt)
    {

              // Set these parameters
              $param_userid=$_SESSION['id'];
              $param_name = $name;
              // $param_password = password_hash($password, PASSWORD_DEFAULT);
              // $param_password =$password;
              $param_email= $email;
              $param_subject= $subject;
              $param_message= $message;
              // $param_dob= $dob; 
              // $param_bloodgroup= $bloodgroup;
        mysqli_stmt_bind_param($stmt, "issss", $param_userid,$param_name,$param_email,$param_subject,$param_message);
    
    if (mysqli_stmt_execute($stmt))
    {
        echo "your response is submitted";
    }
    else{
        echo "Something went wrong... cannot redirect!";
    }

mysqli_stmt_close($stmt);
  }
mysqli_close($conn);
    } 

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us/About Us</title>
  <style>
    form{
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #e1e1e1bd;
        padding: 10px;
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
      	/* filter: blur(5px); */
      	-webkit-filter: blur(5px);
      	z-index: -1;
        background-attachment: fixed;
        text-align:centre;
        background-position: center center;
      }
    * {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: Arial, sans-serif;
  font-size: 16px;
  line-height: 1.5;
  color: #333;
}

.container {
  max-width: 800px;
  margin: 0 auto;
  padding: 40px;
}

h1 {
  font-size: 36px;
  margin-bottom: 20px;
}

p {
  margin-bottom: 30px;
}

.contact {
  display: flex;
  flex-wrap: wrap;
  gap: 40px;
}

form {
  flex: 1;
  max-width: 400px;
}

label {
  display: block;
  margin-bottom: 10px;
  font-size: 18px;
}

input[type="text"],
input[type="email"],
textarea {
  width: 100%;
  padding: 10px;
  margin-bottom: 20px;
  font-size: 16px;
  border-radius: 5px;
  border: 1px solid #ccc;
}

textarea {
  height: 150px;
}

button[type="submit"] {
  display: block;
  width: 100%;
  padding: 10px;
  margin-top: 20px;
  font-size: 18px;
  background-color: #4CAF50;
  color: #fff;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

button[type="submit"]:hover {
  background-color: #3e8e41;
}

.social-icons {
			display: flex;
			justify-content: center;
			align-items: center;
			margin-top: 50px;
		}

		.social-icons img {
			display: inline-block;
			margin-right: 20px;
			color: #fff;
			
			border-radius: 50%;
			width: 50px;
			height: 50px;
			text-align: center;
			line-height: 50px;
			font-size: 20px;
			text-decoration: none;
		}

		.social-icons img:hover {
			background-color: #e1e1e1bd;
            border-radius: 5px;
		}

		.instagram-icon {
			background-color: #E1306C;
		}

		.gmail-icon {
			background-color: #dd4b39;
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
        <li class="nav-item ">
          <a class="nav-link" href="homepage2.php">Home <span class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="logout.php">Logout</a>
        </li>
        </li>
        <li class="nav-item active">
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

  <div class="container">
    <h1>Contact Us/About Us</h1>
    <p>We are a team of professionals dedicated to providing you with the best service possible. Whether you have a question, suggestion, or just want to say hello, we'd love to hear from you. Please feel free to reach out to us using the contact form below or the information provided.</p>
    <div class="contact">
      <form method="post" action="">
        <label for="name">Name</label>
        <input type="text"  name="name" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="subject">Subject</label>
        <input type="text" id="subject" name="subject" required>
        <label for="message">Message</label>
        <textarea id="message" id="message" name="message" required></textarea>
        <button type="submit">Send</button>
      </form>
      <div class="contact-info">
        <h2>Contact Information</h2>
        <ul>
          <li><span>Address:</span> 123 Main St, Anytown USA 12345</li>
          <li><span>Phone:</span> (123) 456-7890</li>
          <li><span>Email:</span> info@yourwebsite.com</li>
          <div class="social-icons">
            <div id="insta">
			<img src="insta.png" id="insta">
            </div>
            <div id="fb" >
			<img src="fb.png"  id="fb">
            </div>
            <div id="gmail">
			<img src="gmail.png"  id="gmail" >
            </div>
		</div>
	</div>
	<script >
       
    document.getElementById("insta").addEventListener("click", function() {
  window.location.href = "https://www.instagram.com/";
});
    document.getElementById("fb").addEventListener("click", function() {
  window.location.href = "https://www.facebook.com/";
});
document.getElementById("gmail").addEventListener("click", function() {
  window.location.href ="mailto:example@gmail.com";
});
document.getElementById("container4").addEventListener("click", function() {
  window.location.href = "vaccentre.php";
});
</script>

    </script>
        </ul>
      </div>
    </div>
  </div>
 
</body>
</html>
