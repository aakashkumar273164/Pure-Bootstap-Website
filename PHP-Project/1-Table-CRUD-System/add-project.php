<?php

$mysqli = new mysqli('localhost', 'hachiekouser', '', 'proj_2');

if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
} 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['submit'])) {
        $tittle      = $_POST['tittle'];

        $description = $_POST['description'];

        $image       = $_FILES['image']['name'];

        $imagetmp    = $_FILES['image']['tmp_name'];

        $uploads     = "uploads/" . $image;

        if (move_uploaded_file($imagetmp, $uploads)) {

            if (!($stmt = $mysqli->prepare("INSERT INTO project(tittle,description,image)VALUES(?,?,?)"))) {
                echo "prepare failed(" . $mysqli->errno . ")" . $mysqli->error;
                die();
            }

            if (!($stmt->bind_param("sss", $tittle, $description, $image))) {
                echo "binding Failed(" . $mysqli->errno . ")" . $mysqli->error;
                die();
            }

            if ($stmt->execute()) {
                header("Location:project-table.php");
                die();
            } else {
                echo "Execution Failed" . $stmt->error;
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"
        integrity="sha256-kmHvs0B+OpCW5GVHUNjv9rOmY0IvSIRcf7zGUDTDQM8="
        crossorigin="anonymous"></script>

    <script>
        $(document).ready(function() {
            $("#btnsubmit").click(function() {
                if ($("#tittle").val() == "") {
                    alert("Please Enter Project Name!!");
                    return false;
                }

                if ($.isNumeric($("#tittle").val())) {
                    alert("Project Name Should be Alfhabetic !!");
                    return false;
                }
                if ($("#tittle").val().length < 5) {
                    alert("Please Enter Name atleast 5 char long!!");
                    return false;
                }

                if ($("#description").val() == "") {
                    alert("Please Enter Project description description!!");
                    return false;
                }
                if ($("#description").val().length < 30) {
                    alert("Please Enter Name atleast 30 char long!!");
                    return false;
                }

                if ($.isNumeric($("#description").val())) {
                    alert("Please Enter Alfabetic Project description!!");
                    return false;
                }

                if ($("#image").val() == "") {
                    alert("Please Select a Image!!");
                    return false;
                }
            })
        });
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light ">

    <div class="container py-4">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card">

                    <div class=" bg-primary text-white text-center">
                        <h4 class="mb-0">Add Project</h4>
                    </div>

                    <div class="card-body">
                        <form action="add-project.php" method="post" enctype="multipart/form-data">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tittle</label>
                        <input type="text" name="tittle" id="tittle" class="form-control" placeholder="Enter Tittle Name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Image</label>
                        <input type="file" name="image" id="image" class="form-control" placeholder="Upload Image">
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" name="submit" id="btnsubmit" class="btn btn-success btn-lg">Submit</button>
                    </div>

                    </form>

                    <div class="text-center mt-3">
                        <a href="project-table.php" class="btn btn-primary">Back</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>