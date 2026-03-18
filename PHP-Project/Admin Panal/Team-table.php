<?php
  
  session_start();

  if(!isset($_SESSION['loggedIn'])){
    
    header('Location:login Form.php');
  }
  ?>

<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    die("Connection failed: " . $mysqli->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Team Table</title>

<!-- Bootstrap 4 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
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
                        <th>Name</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Icon1</th>
                        <th>Icon2</th>
                        <th>Icon3</th>
                        <th width="120">Edit</th>
                        <th width="120">Delete</th>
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
                                <td class='font-weight-bold text-primary'>{$row['Name']}</td>
                                <td>{$row['Description']}</td>
                                <td>";
                                    if (!empty($row['Image']) && file_exists($imgPath)) {
                                        echo "<img src='{$imgPath}' width='80' height='80' class='img-thumbnail rounded'>";
                                    } else {
                                        echo "No Image";
                                    }
                            echo "</td>
                                <td>" . (!empty($row['Icon']) ? "<i class='{$row['Icon']} fa-2x'></i>" : "-") . "</td>
                                <td>" . (!empty($row['Icon2']) ? "<i class='{$row['Icon2']} fa-2x'></i>" : "-") . "</td>
                                <td>" . (!empty($row['Icon3']) ? "<i class='{$row['Icon3']} fa-2x'></i>" : "-") . "</td>
                                <td>
                                    <a href='Edit-team.php?id={$row['ID']}' class='btn btn-warning btn-sm'>
                                        <i class='fas fa-edit'></i>
                                    </a>
                                </td>
                                <td>
                                    <a href='Delete-team.php?id={$row['ID']}' class='btn btn-danger btn-sm'
                                       onclick=\"return confirm('Are you sure to delete?')\">
                                       <i class='fas fa-trash-alt'></i>
                                    </a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='9'>No data found</td></tr>";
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
