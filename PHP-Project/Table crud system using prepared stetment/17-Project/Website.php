<?php
$mysqli = new mysqli("localhost", "hachikouser", "hachikopass", "db-2026");

if ($mysqli->connect_errno) {
  echo 'Failed to connect to Mysql' . $mysqli->connect_error;
  die;
}

// if (isset($_POST['submit'])) {

//   $name = $_POST['name'];
//   $email = $_POST['email'];
//   $message = $_POST['message'];

//   $stmt = $mysqli->prepare("INSERT INTO contact_tab (name, email, message) VALUES (?, ?, ?)");
//   $stmt->bind_param("sss", $name, $email, $message);

//   if ($stmt->execute()) {
//     echo "<script>
//         alert('Message Sent Successfully');
//         </script>";
//   } else {
//     echo "Error: " . $stmt->error;
//   }

//   $stmt->close();
// }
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
          <a href='add-skill.php?id=".$row['id']."' class="btn btn-outline-warning">Add Skill</a>
        </div>
      </div>
      <div class="row text-center">

        <?php
        $res = $mysqli->query("SELECT * FROM skill1");
        if ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {

            $id = $row['id'];
        ?>

            <div class="col-lg-4 col-sm-12 max-auto mb-5">
              <i class="<?php echo "{$row['Icon']}"; ?> fa-6x text-warning mb-3"></i><h1 class="text-secondary">
                <?php echo "<td>{$row['Title']}</td>"; ?>
              </h1>
              <p class="text-muted my-4"><?php echo "<td>{$row['Description']}</td>" ?></p>
              <a href="#" class="btn btn-outline-warning">Learn More</a>
              <a href='Update-skill.php?id=<?php echo $row['id'] ?>' class="btn btn-outline-warning">Update Skill </a>
              <a href='Delete-skill.php?id=<?php echo $row['id'] ?>' class="btn btn-outline-warning" onclick="return confirm('Are you sure?');">Delete Skill</a>
              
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
      $res = $mysqli->query("SELECT * FROM Project");
      if ($res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
      ?>


          <div class="col-lg-3 col-sm-12 max-auto mb-5">
            <img src="<?php echo $row['image']; ?>" class="img-thumbnail" alt="Image is not found">
            <h1 class="text-secondary">


              <?php echo "<td>{$row['Title']}</td>"; ?>
            </h1>
            <?php echo "<td>{$row['Description']}</td>" ?></p>

          </div>
      <?php
        }
      }
      ?>
    </div>
  </div>
  </section>
  <section class="p-2 p-sm-5 bg-secondary">

    <!-- Team section -->

    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12  text-center mb-3">
          <h1 class="text-warning display-2">Team</h1>
          <p class="lead text-light">Lorem ipsum dolor sit amet consectetur adipisicing elit. Pariatur,</p>
         
        </div>
      </div>
      <div class="row">

        <?php
        $res = $mysqli->query("SELECT * FROM team");

        if ($res->num_rows > 0) {
          while ($row = $res->fetch_assoc()) {
        ?>
            <div class="col-lg-4">
              <div class="card">
                <img src="<?php echo $row['Image']; ?>" class="img-thumbnail" alt="Image is not found">

                <div class="card-body">
                  <div class="card-title">

                    <h3 class="text-muted"><?php echo "<td> {$row['Name']}</td>"; ?></h3>


                  </div>

                  <div class="card-subtitle"></div>
                  <p class="lead text-secondary">

                    <?php echo "<td> {$row['Description']}</td>"; ?>

                  </p>
                  <i class="<?php echo "{$row['Icon']}"; ?>  fa-2x   mx-2 text-primary"></i>
                  <i class="<?php echo "{$row['Icon2']}"; ?> fa-2x   mx-2 text-info"></i>
                  <i class="<?php echo "{$row['Icon3']}"; ?> fa-2x   mx-2 text-danger"></i>

                </div>
              </div>
            </div>
        <?php
          }
        }
        ?>
  </section>


  <!-- Progress -->

  <section class="p-5">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12 text-center mb-3">
          <h1 class="text-warning display-2">Progress</h1>
          <p class="lead text-secondary">Lorem ipsum dolor sit amet consectetur
            orem ipsum dolor sit amet consectetur adipisicing elit. Pariatur,</p>

        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-6 text-secondary">

          <?php
          $res = $mysqli->query("SELECT * FROM progress");
          if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
          ?>

              <h2><?php echo "<td>{$row['Course']}</td>"; ?></h2>
              <div class="progress bg-secondary mb-3">
                <div class="progress-bar text-center text-light <?php echo "{$row['Color']}"; ?> "
                  style="width:<?php echo "{$row['Width']}"; ?>%;">
                  <?php echo "{$row['Percentage']}"; ?>%
                </div>
              </div>
          <?php
            }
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

          <form method="POST">

            <div class="form-group">
              <label>Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Message</label>
              <textarea name="message" class="form-control" rows="3" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-outline-warning btn-block">
              Submit Question
            </button>

          </form>

        </div>
      </div>
    </div>
  </section>