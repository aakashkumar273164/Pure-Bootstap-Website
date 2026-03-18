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

   <!-- Team section -->

  <section class="p-2 p-sm-5 bg-light">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 text-center mb-3">
          <h1 class="text-warning display-2">Team</h1>
          <p class="lead text-light">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur,
          </p>
        </div>
      </div>

      <div class="row">
        <?php
        $res = $mysqli->query("SELECT * FROM team1");

        if ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {

            $imgPath = "uploads/" . $row['Image'];
        ?>

            <div class="col-lg-4 mb-4">
              <div class="card h-100">

                <?php if (!empty($row['Image']) && file_exists($imgPath)) { ?>
                  <img src="<?php echo $imgPath; ?>"
                    class="card-img-top"
                    style="height:250px; object-fit:cover;"
                    alt="Team Image">
                <?php } else { ?>
                  <img src="https://via.placeholder.com/300x250?text=No+Image"
                    class="card-img-top"
                    alt="No image">
                <?php } ?>

                <div class="card-body text-center">

                  <h3 class="text-muted">
                    <?php echo $row['Name']; ?>
                  </h3>

                  <p class="lead text-secondary">
                    <?php echo $row['Description']; ?>
                  </p>

                  <i class="<?php echo $row['Icon']; ?> fa-2x mx-2 text-primary"></i>
                  <i class="<?php echo $row['Icon2']; ?> fa-2x mx-2 text-info"></i>
                  <i class="<?php echo $row['Icon3']; ?> fa-2x mx-2 text-danger"></i>

                </div>
              </div>
            </div>

        <?php
          }
        } else {
          echo "<div class='col-12 text-center text-white'>No Team Data Found</div>";
        }
        ?>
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