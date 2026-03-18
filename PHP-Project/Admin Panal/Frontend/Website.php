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

  <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>

    <script>
        $(document).ready(function() {

            $("#btnsubmit").click(function() {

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
</head>

<body>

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


  <!-- Skills -->

  <section class="bg-light p-5">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 text-center mb-3">
          <h1 class="text-warning display-2">Skills</h1>
          <p class="lead text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>

          <a href="#" class="btn btn-outline-primary">Learn More</a>
          <a href='add-skill.php?id=".$row[' id']."' class="btn btn-outline-warning">Add Skill</a>
        </div>
      </div>
      <div class="row text-center">

        <?php
        $res = $mysqli->query("SELECT * FROM skill2");
        if ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {

            $id = $row['ID'];
        ?>

            <div class="col-lg-4 col-sm-12 max-auto mb-5">
              <i class="<?php echo "{$row['Icon']}"; ?> fa-6x text-warning mb-3"></i>
              <h1 class="text-secondary">
                <?php echo "<td>{$row['Title']}</td>"; ?>
              </h1>
              <p class="text-muted my-4"><?php echo "<td>{$row['Description']}</td>" ?></p>
              <a href="#" class="btn btn-outline-warning">Learn More</a>

            </div>
        <?php
          }
        }
        ?>
      </div>
    </div>
  </section>

  <!-- Project Section -->

  <div class="row">
    <div class="col-lg-12 text-center mb-3">
      <h1 class="text-warning display-2">Projects</h1>
      <p class="lead text-secondary">Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur,</p>
    </div>

    <div class="row text-center">

      <?php
      $res = $mysqli->query("SELECT * FROM Project1");
      if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
      ?>

          <div class="col-lg-3 col-sm-12 max-auto mb-5">

            <img src="uploads/<?php echo $row['Image']; ?>"
              class="img-thumbnail"
              alt="Image not found">

            <h1 class="text-secondary">
              <?php echo $row['Title']; ?>
            </h1>

            <p class="text-muted">
              <?php echo $row['Description']; ?>
            </p>

          </div>

      <?php
        }
      } else {
        echo "<p>No project found</p>";
      }
      ?>
    </div>

  </div>
  </section>
  <!-- Team section -->

  <section class="p-2 p-sm-5 bg-secondary">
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



  <!-- Progress -->

  <section class="p-5">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 text-center mb-3">
          <h1 class="text-warning display-2">Progress</h1>
          <p class="lead text-secondary">
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur,
          </p>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-6 text-secondary">

          <?php
          $res = $mysqli->query("SELECT * FROM progress1");

          if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {

              $width = (int)$row['Width'];
          ?>

              <h4 class="mb-2">
                <?php echo $row['Course']; ?>
              </h4>

              <div class="progress bg-secondary mb-4" style="height:25px;">
                <div class="progress-bar text-light <?php echo $row['Color']; ?>"
                  style="width:<?php echo $width; ?>%;">
                  <?php echo $row['Percentage']; ?>%
                </div>
              </div>

          <?php
            }
          } else {
            echo "<div class='text-center'>No Progress Data Found</div>";
          }
          ?>

        </div>
      </div>
    </div>
  </section>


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

          <form action="Contact-table.php" method="POST">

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
