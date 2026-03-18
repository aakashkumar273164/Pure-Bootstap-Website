<?php
  
  session_start();

  if(!isset($_SESSION['loggedIn'])){
    
    header('Location:login Form.php');
  }
  ?>

<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');

if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Progress Table</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
</head>

<body class="bg-light">
    <div class="d-flex">
    <?php
    include "sidebar.php";
    ?>

<div class="container mt-5">

    <div class="card shadow-lg rounded">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
    
          <h4 class="mb-0">Skill Details</h4>

    <div>
        <a href="Add-skill.php" class="btn btn-light btn-sm font-weight-bold">Add Skill</a>

        <a href="login Form.php" class="btn btn-danger btn-sm">Log Out</a>
    </div>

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
                        <th width="120">Edit</th>
                        <th width="120">Delete</th>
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
                            <td>
                                <a href='Edit-progress.php?id={$row['id']}' class='btn btn-warning btn-sm'>
                                    <i class='fas fa-edit'></i>
                                </a>
                            </td>
                            <td>
                                <a href='Delete-progress.php?id={$row['id']}' class='btn btn-danger btn-sm'
                                   onclick=\"return confirm('Are you sure you want to delete this record?')\">
                                   <i class='fas fa-trash-alt'></i>
                                </a>
                            </td>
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
  
<footer class="text-center p-4  bg-secondary text-white">
    © 2026 All Rights Reserved | Designed & Developed by Aakash Kumar
</footer>


</body>
</html>
