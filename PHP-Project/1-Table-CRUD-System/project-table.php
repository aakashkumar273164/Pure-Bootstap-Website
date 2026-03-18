<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
</head>

<body class="bg-dark">
    <nav class="navbar navbar-expand-md navbar-light bg-dark justify-content-center">
        <div>
 
            <ul class="navbar-nav">

                <li class="nav-item"> <a class="nav-link text-light text-uppercase font-weight-bold px-3" href="skill-table.php">Skills</a></li>
                <li class="nav-item"><a class="nav-link text-light text-uppercase font-weight-bold px-3" href="project-table.php">Projects</a></li>
                <li class="nav-item"> <a class="nav-link text-light text-uppercase font-weight-bold px-3" href="team-table.php">Team</a></li>
                <li class="nav-item"> <a class="nav-link text-light text-uppercase font-weight-bold px-3" href="progress-table.php">Progress</a>
                </li>
            </ul>
        </div>
    </nav>

    <?php

    $mysqli = new mysqli('localhost', 'hachiekouser', '', 'proj_2');

    if ($mysqli->connect_errno) {
        echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
        die;
    }

    ?>

    <table class="table-striped table-bordered table-hover mt-5 "
        style="background-color: darkgrey; text-align: center; " cellpadding="30" cellspacing="" align="center">
        <tr>
            <th style="border:none;background-color: darkgrey"> <a href="add-project.php" class="btn btn-secondary btn-sm" style="border:none;"> Add <i class="fas fa-plus-circle"></i></a></th>
            <th style="border:none;background-color: darkgrey" class="">Project Details</th>

        </tr>
        <tr>
            <th>ID</th>
            <th>Tittle</th>
            <th>Description</th>
            <th>Image</th>
            <th><button class="btn btn-secondary btn-md" type="button">Edit</button></th>
            <th><button class="btn btn-secondary btn-md" type="button">Delete</button></th>

        </tr>
        <?php
        $res = $mysqli->query("select * from project");
        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                <td>{$row['ID']}</td> 
                <td>{$row['Tittle']}</td> 
                <td>{$row['Description']}</td> 
                <td>{$row['Image']}</td>  

         <td>
            <a href='edit-project.php?id=" . $row['ID'] . "' class='btn btn-secondary'>
                <i class='fas fa-edit fa-2x'></i>
            </a>
         </td> 

            <td>
             <a  href='delete-project.php?id=" . $row['ID'] . "' 
             class='btn btn-secondary'
             onclick=\"return confirm('Are You sure for delete data!!') \">
             <i class='fas fa-trash-alt fa-2x'></i>
             </a>
             </td> 
        </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No data found</td></tr>";
        }

        ?>
    </table>
</body>

</html>