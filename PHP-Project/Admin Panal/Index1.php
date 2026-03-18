<?php
  
  session_start();

  if(!isset($_SESSION['loggedIn'])){
    
    header('Location:login Form.php');
  }

$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Tables</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>

<body class="bg-light">


    <h2 class="bg-info p-3 text-center">


        <span>Welcome To Admin Panel</span>



    </h2>


    <div class="d-flex">

        <?php include "sidebar.php"; ?>

        <div class="container-fluid ">

            <!-- Skill Table -->

            <div class="card shadow-lg rounded mb-5">

                <div class="card-header bg-primary text-white">
                                        <a href="login Form.php"> <button type="button" class="btn btn-danger ml-3 mt-2 btn-sm float-right">Log Out</button></a>

                    
                    <h4 class="mb-0">Skill Details</h4>
                </div>
                

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover text-center">

                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Icon</th>
                            </tr>

                        </thead>
                        <tbody>





                            <?php
                            $res = $mysqli->query("SELECT * FROM skill2");

                            if ($res->num_rows > 0) {

                                while ($row = $res->fetch_assoc()) {

                                    echo "<tr><td>{$row['ID']}</td><td class='font-weight-bold text-primary'>

                        {$row['Title']}</td><td>{$row['Description']}</td><td><i class='

                        {$row['Icon']}' style='font-size:24px'></i></td></tr>";
                                }
                            } else {

                                echo "<tr><td colspan='4'>No data found</td></tr>";
                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            </div>



            <!--  Project Table -->

            <div class="card shadow-lg rounded mb-5">

                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">Project Details</h4>



                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover text-center">

                        <thead class="thead-dark">
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Image</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php

                            $res = $mysqli->query("SELECT * FROM project1");

                            if ($res->num_rows > 0) {

                                while ($row = $res->fetch_assoc()) {

                                    echo "<tr>

                <td>{$row['ID']}</td>

            <td class='font-weight-bold text-primary'>
            {$row['Title']}
             </td>

             <td>{$row['Description']}</td>

             <td>
            <img src='uploads/{$row['Image']}'
            width='90'
             class='img-thumbnail rounded'>
        </td>
            </tr>";
                                }
                            } else {

                                echo "<tr><td colspan='6'>No data found</td></tr>";
                            }

                            ?>

                        </tbody>

                    </table>

                </div>

            </div>



            <!--  Team Table  -->

            <div class="card shadow-lg rounded">

                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">Team Details</h4>



                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover text-center">

                        <thead class="thead-dark">

                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Icon1</th>
                                <th>Icon2</th>
                                <th>Icon3</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $res = $mysqli->query("SELECT * FROM team1");

                            if ($res && $res->num_rows > 0) {

                                while ($row = $res->fetch_assoc()) {

                                    $imgPath = "uploads/" . $row['Image'];

                                    echo "<tr>

<td>{$row['ID']}</td>

<td class='font-weight-bold text-primary'>
{$row['Name']}
</td>

<td>{$row['Description']}</td>

<td>";
      if (!empty($row['Image']) && file_exists($imgPath)) {

      echo "<img src='{$imgPath}' width='80' height='80' class='img-thumbnail rounded'>";
      } else {
      echo "No Image";
     }
      echo "</td> <td>" .

      (!empty($row['Icon']) ? "<i class='{$row['Icon']} fa-2x'></i>" : "-") ."</td><td>" .

      (!empty($row['Icon2']) ? "<i class='{$row['Icon2']} fa-2x'></i>" : "-") . "</td><td>" .

      (!empty($row['Icon3']) ? "<i class='{$row['Icon3']} fa-2x'></i>" : "-") . "</td></tr>";
     }
       } else {

    echo "<tr><td colspan='9'>No data found</td></tr>";
     }

     ?>
      </tbody>
         </table>
            </div>

            </div>

            <!-- Progress Table  -->

            <div class="card shadow-lg rounded mt-5">

                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">Progress Details</h4>


                </div>

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover text-center">

                        <thead class="thead-dark">

                            <tr>
                                <th>ID</th>
                                <th>Percentage</th>
                                <th>Course</th>
                                <th>Color</th>
                                <th>Width</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php

                            $res = $mysqli->query("SELECT * FROM progress1");

                            if ($res->num_rows > 0) {

                                while ($row = $res->fetch_assoc()) {

             echo "<tr>

                <td>{$row['id']}</td>

                <td>{$row['Percentage']}</td>

                <td>{$row['Course']}</td>

                <td>{$row['Color']}</td>

                <td>{$row['Width']}</td>
             </tr>";

            }
             } else {
               echo "<tr><td colspan='7'>No data found</td></tr>";
            }

            ?>

            

                        </tbody>

                    </table>

                </div>

            </div>


        </div>

    </div>

    <!-- Footer -->

   <footer class="text-center p-4  bg-secondary text-white">
    © 2026 All Rights Reserved | Designed & Developed by Aakash Kumar
</footer>

</body>

</html>