<?php
$mysqli = new mysqli('localhost','root','','table1');
if ($mysqli->connect_errno) {
    die;
}

$id = $_GET['id'];
$res = $mysqli->query("SELECT * FROM student WHERE id=$id");
$row = $res->fetch_assoc();

if (isset($_POST['submit'])) {
    $name    = $_POST['name'];
    $college = $_POST['college'];
    $branch  = $_POST['branch'];
    $fee     = $_POST['fee'];
    $gender  = $_POST['gender'];

    $query = "UPDATE student SET  name='$name',college='$college',branch='$branch',fee='$fee',gender='$gender' WHERE id=$id";

    if ($mysqli->query($query)) {
        header("Location: StudentTable.php");
        exit();
    }
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary">
    <div class="container mt-5">
        <div class="card col-md-6 mx-auto">

            <div class="card-header bg-warning text-center">
                <h4>Edit Student Details</h4>
            </div>

            <div class="card-body">
                <form method="post">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control"
                            value="<?= $row['Name'] ?>">
                    </div>

                    <div class="mb-3">
                        <label>College</label>
                        <input type="text" name="college" class="form-control"
                            value="<?= $row['College'] ?>">
                    </div>

                    <div class="mb-3">
                        <label>Branch</label>
                        <select name="branch" class="form-control">
                            <option value="CSE" <?= $row['Branch'] == "CSE" ? "selected" : "" ?>>CSE</option>
                            <option value="ME" <?= $row['Branch'] == "ME" ? "selected" : "" ?>>ME</option>
                            <option value="IT" <?= $row['Branch'] == "IT" ? "selected" : "" ?>>IT</option>
                            <option value="CE" <?= $row['Branch'] == "CE" ? "selected" : "" ?>>CE</option>
                            <option value="EE" <?= $row['Branch'] == "EE" ? "selected" : "" ?>>EE</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Fee</label>
                        <input type="number" name="fee" class="form-control"
                            value="<?= $row['Fee'] ?>">
                    </div>

                    <div class="mb-3">
                        <label>Gender</label>
                        <br>
                        <input type="radio" name="gender" value="Male"
                            <?= $row['Gender'] == "Male" ? "checked" : "" ?>>
                        Male<input type="radio" name="gender" value="Female"
                            <?= $row['Gender'] == "Female" ? "checked" : "" ?>> Female
                    </div>

                    <button type="submit" name="submit" class="btn btn-success">Update</button>
                    <a href="StudentTable.php" class="btn btn-secondary">Back</a>

                </form>
            </div>
        </div>
    </div>
</body>

</html>




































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
            <th style="border:none;background-color: darkgrey"> 
                <a href="add-skill.php" class="btn btn-secondary btn-sm" style="border:none;"> Add </a>
                    <i class="fas fa-plus-circle"></i></th>
        </tr>
        <tr>
            <th>ID</th>
            <th>Tittle</th>
            <th>Description</th>
            <th>Icon</th>
            <th><button class="btn btn-secondary btn-md" type="button">Edit</button></th>
            <th><button class="btn btn-secondary btn-md" type="button">Delete</button></th>

        </tr>
        <?php
        $res = $mysqli->query("select * from skill");
        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                <td>{$row['ID']}</td> 
                <td>{$row['Tittle']}</td> 
                <td>{$row['Description']}</td> 
                <td>{$row['Icon']}</td>  

         <td>
            <a href='edit-skill.php?id=" . $row['ID'] . "' class='btn btn-secondary'>
                <i class='fas fa-edit fa-2x'></i>
            </a>
         </td> 

            <td>
             <a  href='delete-skill.php?id=" . $row['ID'] . "' 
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










<th style="border:none;background-color: darkgrey"> <a href="add-project.php" class="btn btn-secondary btn-sm" style="border:none;"> Add <i class="fas fa-plus-circle"></i></a></th>