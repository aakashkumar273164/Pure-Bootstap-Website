<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');

if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);
    $icon        = trim($_POST['icon']);
    $icon2       = trim($_POST['icon2']);
    $icon3       = trim($_POST['icon3']);

    if (!empty($_FILES['image']['name'])) {
        $image    = $_FILES['image']['name'];
        $imagetmp = $_FILES['image']['tmp_name'];
        $image    = time() . "_" . $image;
        $uploads  = "uploads/" . $image;

        if (move_uploaded_file($imagetmp, $uploads)) {
            $stmt = $mysqli->prepare("INSERT INTO team1(name,description,image,icon,icon2,icon3) VALUES(?,?,?,?,?,?)");
            $stmt->bind_param("ssssss", $name, $description, $image, $icon, $icon2, $icon3);
            if ($stmt->execute()) {
                header("Location:Team-table.php");
                die;
            } else {
                echo "Execution Failed: " . $stmt->error;
            }
        } else {
            echo "Image upload failed!";
        }
    } else {
        echo "Please select an image.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Team Member</title>

<!-- Bootstrap 4 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>

<script>
$(document).ready(function() {
    $("#btnsubmit").click(function() {
        if ($("#name").val().trim() == "") {
            alert("Please Enter Team Member Name!!"); return false;
        }
        if ($.isNumeric($("#name").val())) {
            alert("Team Member Name Should be Alphabetic!!"); return false;
        }
        if ($("#description").val().trim() == "" || $("#description").val().length < 30) {
            alert("Description must be at least 30 characters!!"); return false;
        }

        if ($.isNumeric($("#description").val())) {
             alert("Description must be alphabetic!");
                   return false;
        }

         if ($("#image").val() == "") {
                    alert("Please Select an Image!!");
                    return false;
                }

        if ($("#icon").val().trim() == "" || $("#icon2").val().trim() == "" || $("#icon3").val().trim() == "") {
            alert("Please Enter All Icon Classes!!"); return false;
        }
    });
});
</script>

</head>

<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg rounded">

                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">Add Team Member</h4>
                </div>

                <div class="card-body">

                    <form action="Add-team.php" method="post" enctype="multipart/form-data">

                        <div class="form-group">
                            <label class="font-weight-bold">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Team Member Name" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Description</label>
                            <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Image</label>
                            <input type="file" name="image" id="image" class="form-control-file" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Icon 1</label>
                            <input type="text" name="icon" id="icon" class="form-control" placeholder="Enter First Icon Class" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Icon 2</label>
                            <input type="text" name="icon2" id="icon2" class="form-control" placeholder="Enter Second Icon Class" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Icon 3</label>
                            <input type="text" name="icon3" id="icon3" class="form-control" placeholder="Enter Third Icon Class" required>
                        </div>

                        <button type="submit" name="submit" id="btnsubmit" class="btn btn-success btn-block btn-lg font-weight-bold">Submit Team Member</button>

                    </form>

                    <div class="text-center mt-4">
                        <a href="Team-table.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Table
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
