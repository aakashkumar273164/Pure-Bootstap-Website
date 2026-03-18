<?php

$mysqli = new mysqli("localhost","root","","db-1");

if($mysqli->connect_errno){
    die("Connection Failed : ".$mysqli->connect_error);
}

if(isset($_POST['submit'])){

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$query = "INSERT INTO contact1 (name,email,message) VALUES ('$name','$email','$message')";

$result = $mysqli->query($query);
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="title icon" type="image/png" href="./final-project/bs-img.png">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
    integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
  <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>

    <script>
        $(document).ready(function() {

            $("#submit").click(function() {

                if ($("#name").val() == "") {
                    alert("Please Enter Your Name!!");
                    return false;
                }

                if ($.isNumeric($("#name").val())) {
                    alert("Name Should be Alfhabetic !!");
                    return false;
                }

                if ($("#email").val() == "") {
                    alert("Please Enter Your Email ID!!");
                    return false;
                }

                if (($('#email').val().indexOf('.') - $('#email').val().indexOf('@')) < 2) {
                    alert("Please enter a valid email");
                    return false;
                }

                if ($("#message").val() == "") {
                    alert("Please Enter Your Message!!");
                    return false;
                }

                if ($("#message").val().length < 30) {
                    alert("Message atleast 30 char long!!");
                    return false;
                }

            })

        });
    </script>

  <title>Document</title>
</head>

<body>
    <nav class="navbar navbar-expand-md navbar-light bg-dark">
    <a href="#" class="navbar-brand"><i class="fas fa-child text-warning fa-2x"></i></a>

    <button type="button" class="navbar-toggler bg-light" data-toggle="collapse" data-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav">

        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="1-Skill.php">Skills</a></li>
        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="2-Project.php">Project</a></li>
        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="3-Team.php">Team</a></li>
        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="4-Progress.php">Progress</a></li>
        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="5-Contact.php">Contact</a> </li>

      </ul>

      <form action="" class="form-inline">
        <div class="input-group">
          <input type="text" placeholder="Search Here" class="form-control">
          <div class="input-group-append">
            <button type="button" class="btn">
              <i class="fas fa-search text-muted"></i>
            </button>
          </div>
        </div>
      </form>
    </div>
  </nav>

  <!-- Contact -->
  <section class="p-5 bg-light">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 text-center mb-3">
          <h1 class="text-warning display-2">Contact Us</h1>
          <p class="lead text-secondary">Fill the form and data will go to database</p>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-10">

          <form method="POST">

            <div class="form-group">
              <label>Name</label>
              <input type="text" name="name" id="name" class="form-control" >
            </div>

            <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" id="email" class="form-control" >
            </div>

            <div class="form-group">
              <label>Message</label>
              <textarea name="message" id="message" class="form-control" rows="3" ></textarea>
            </div>

            <button type="submit" name="submit" id="submit" class="btn btn-outline-warning btn-block">
              Submit Question
            </button>

          </form>

        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->

   <footer class="bg-secondary">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 text-center">
          <h1 class="text-white font-weight-light text-capitalize p-3">
            Pure bootstrap project
          </h1>
          <h3 class="text-light font-weight-light font-italic mb-3">
            Lorem ipsum dolor sit amet.
          </h3>
          <div class="py-2">
            <a href="#">
              <i class="fab fa-facebook fa-2x text-primary mx-3"></i>
            </a>
               <a href="#">
              <i class="fab fa-google-plus fa-2x text-danger mx-3"></i>
            </a>
               <a href="#">
              <i class="fab fa-twitter fa-2x text-info mx-3"></i>
            </a>
               <a href="#">
              <i class="fab fa-youtube fa-2x text-danger mx-3"></i>
            </a>
          </div>
          <p class="text-light py-4 m-0">
            &copy;Copyright 2021 -  By Creativewarriors
          </p>
        </div>
      </div>
    </div>
   </footer>
</body>
</html>