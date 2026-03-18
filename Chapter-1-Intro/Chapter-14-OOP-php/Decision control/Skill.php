<?php
$mysqli = new mysqli('localhost','hachikouser','hachikopass','db-2026');

if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql: ' . $mysqli->connect_error;
    die();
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
  <div class="bg-primary"></div>

  <nav class="navbar navbar-expand-md navbar-light bg-dark">
    <a href="#" class="navbar-brand"><i class="fas fa-child text-warning fa-2x"></i></a>

    <button type="button" class="navbar-toggler bg-light" data-toggle="collapse" data-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="#">Skills</a></li>
        
        <li class="nav-item dropdown"><a class="nav-link text-light text-uppercase font-weight-bold px-3 dropdown-toggle" data-toggle="dropdown" href="#">Project</a>


          <div class="dropdown-menu">

            <a class="dropdown-item" href="#">Project 1</a>
            <a class="dropdown-item" href="#">Project 2</a>
            <a class="dropdown-item" href="#">Project 3</a>
            <a class="dropdown-item" href="#">Project 4</a>
          </div>
        </li>

        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="#">Team</a></li>
        <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="#">Contact</a>
         
        
        </li>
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

   <!-- Skills -->
  <section class="bg-light p-5">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 text-center mb-3">
          <h1 class="text-warning display-2">Skills</h1>
          <p class="lead text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur,</p>
          <a href="">Learn More</a>
        </div>

      </div>
      <div class="row text-center">
        <div class="col-lg-4 col-sm-12 max-auto mb-5">
          <i class="fas fa-desktop fa-6x text-warning mb-3"></i>
          <h1 class="text-secondary">Development</h1>
          <p class="text-muted my-4">Lorem ipsum dolor sit amet.Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Ea, veniam.</p>
          <a href="#" class="btn btn-outline-warning">Learn More</a>
        </div>


        <div class="col-lg-4 col-sm-12 max-auto mb-5">
          <i class="fas fa-edit fa-6x text-warning mb-3"></i>
          <h1 class="text-secondary">Design</h1>
          <p class="text-muted my-4">Lorem ipsum dolor sit amet.Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Ea, veniam.</p>
          <a href="#" class="btn btn-outline-warning">Learn More</a>
        </div>


        <div class="col-lg-4 col-sm-12 max-auto mb-5">
          <i class="fas fa-cogs fa-6x text-warning mb-3"></i>
          <h1 class="text-secondary">Creativity</h1>
          <p class="text-muted my-4">Lorem ipsum dolor sit amet.Lorem ipsum dolor sit amet
            consectetur adipisicing elit. Ea, veniam.</p>
          <a href="#" class="btn btn-outline-warning">Learn More</a>
        </div>
        <div class="col-lg-4"></div>
        <div class="col-lg-4"></div>
        


         