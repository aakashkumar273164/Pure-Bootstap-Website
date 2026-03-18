<?php
$mysqli = new mysqli("localhost", "root", "", "db-1");

if ($mysqli->connect_errno) {
  echo 'Failed to connect to Mysql' . $mysqli->connect_error;
  die;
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

  <!-- Banner -->

  <section>
    <div class="container-fluid">
      <div class="row bg-info justify-content-center align-items-center" style="height: 100vh;">
        <div class="col-sm-10 text-center">
          <h1 class="display-2 text-capitalize">
            <span class="text-warning">pure bootstrap</span>
            <span class="text-white font-weight-bold">Website</span>
          </h1>
          <h2 class="font-weight-light font-italic text-light">
            Lorem ipsum dolor, sit amet consectetur adipisicing.
          </h2>
          <a href="#" class="btn btn-warning btn-lg px-4 m-3">Press Here</a>
          <a href="#" class="btn btn-danger btn-lg px-4 m-3">Press Here</a>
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

