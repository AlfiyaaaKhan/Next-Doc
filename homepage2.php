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
    <title>Home Page</title>
    <style>
      .bg{
        width: 100%;
    position: absolute;
    padding-top: 400px;
    z-index: -1;
    /* opacity: 0.6; */
    top: 0%;
    left: 0%;
    /* position: fixed; */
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
        max-height: 100px;
        max-width: 100px;
        margin-left: 5  px;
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

      p{
        padding-left: 8px;
      }



      </style>
    </head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" href="homepage2.css" >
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
          <a class="nav-link" href="yourprofile.php">Profile</a>
        </li> 
      </ul>
      <div class="navbar-collapse collapse">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="yourprofile.php" style="color:white;" > <img src="icons8-fraud-48.png"> <?php echo "Welcome ". $_SESSION['username']?></a>
          </li>
          
          
        </ul>
      </div>
    </nav>
    
    <div class="container mt-4">
  <h3><?php echo "Welcome ". $_SESSION['username']?>! We are glad to serve you.</h3>
  <hr>
    
    <div class="contaner">
            <div class="slide active">
              <img src="sl1.png" class="image1" id="image1" alt="" />
            </div>
            <div class="slide">
              <img src="sl2.png" class="image2" id="image2" alt=""/>
            </div>
            <div class="slide">
              <img src="sl3.png" class="image3" id="image3" alt="" />
            </div>
            <div class="slide">
              <img src="sl4.png" class="image4" id="image4" alt=""/>
            </div>
          <div id="button-prev" class="slider-button"> < </div>
          <div id="button-next" class="slider-button"> > </div>
          <div class="dots-contaner">
            <div class="dot activeDot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
            <div class="dot"></div>
          </div>
        </div>
    
        <script>
          let slides = document.getElementsByClassName("slide");
    let navlinks = document.getElementsByClassName("dot");
    let currentSlide = 0;
    
    document.getElementById("button-next").addEventListener("click", () => {
      changeSlide(currentSlide + 1);
    });
    document.getElementById("button-prev").addEventListener("click", () => {
      changeSlide(currentSlide - 1);
    });
    
    function changeSlide(moveTo) {    
      console.log("c",currentSlide);
      if (moveTo >= slides.length) {
        moveTo = 0;
      }
      if (moveTo < 0) {
        moveTo = slides.length - 1;
      }
    
      slides[currentSlide].classList.toggle("active");
      navlinks[currentSlide].classList.toggle("activeDot");
      slides[moveTo].classList.toggle("active");
      navlinks[moveTo].classList.toggle("activeDot");
      currentSlide = moveTo; 
    }
    
    document.querySelectorAll(".dot").forEach((bullet, bulletIndex) => {
      bullet.addEventListener("click", () => {
        if (currentSlide !== bulletIndex) {
          changeSlide(bulletIndex);
        }
      });
    });

    window.onload=setInterval(function() {
      changeSlide(currentSlide+1)
    },3000); 

      document.getElementById("image1").addEventListener("click", function() {
  window.location.href = "find_disease.php";
});
    document.getElementById("image2").addEventListener("click", function() {
  window.location.href = "medicine.php";
});
document.getElementById("image3").addEventListener("click", function() {
  window.location.href = "nearby.php";
});
document.getElementById("image4").addEventListener("click", function() {
  window.location.href = "vaccentre.php";
});
        </script>

</div>
<div class="containers" id="conatiners">
<div class="container1" id="container1">
  <img class="finddisease" src="fd.png" alt="find disease image">
 <a class="linktfd" href="finddisease.php" >Find out about your disease</a>
 <p>this will give suggestion of probable disease according to your symptoms input</p>
    </div>
    <div class="container2" id="container2">
  <img class="medicine" src="meds.png" alt="find disease image">
  <a class="linktfd" href="medicine.php" >Medicine uses for?</a>
  <p>wonder the medicine you're intaking is correct for your diseease , here share its chemical name and we will tell you what its for</p>
    </div>
    </div>
  <div class="containers2" id="containers2">
    <div class="container3" id="container3">
  <img class="finddisease" src="conslt.png" alt="find disease image">
  <a class="linktfd" href="nearby.php" >Want a specialist nearby you!!</a>
  <p>this will give suggestion of probable disease according to your symptoms input</p>
    </div>
    <div class="container4" id="container4">
  <img class="vaccination" src="vaccine.png" alt="find disease image">
  <a class="linktfd" href="vaccentre.php" >Nearby vaccination centers</a>
  <p>this will give suggestion of probable disease according to your symptoms input</p>
    </div>
    </div>
    <script>
    document.getElementById("container1").addEventListener("click", function() {
  window.location.href = "find_disease.php";
});
    document.getElementById("container2").addEventListener("click", function() {
  window.location.href = "medicine.php";
});
document.getElementById("container3").addEventListener("click", function() {
  window.location.href = "nearby.php";
});
document.getElementById("container4").addEventListener("click", function() {
  window.location.href = "vaccentre.php";
});
</script>


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <!-- <script src=" " integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script> -->
  </body>
</html>

  