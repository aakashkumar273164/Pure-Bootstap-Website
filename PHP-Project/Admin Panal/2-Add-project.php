<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['submit'])) {

        $title       = trim($_POST['title']);
        $description = trim($_POST['description']);

        if (!empty($_FILES['image']['name'])) {

            $image    = $_FILES['image']['name'];
            $imagetmp = $_FILES['image']['tmp_name'];

            $image = time() . "_" . $image;
            $uploads = "uploads/" . $image;

            if (move_uploaded_file($imagetmp, $uploads)) {

                if (!($stmt = $mysqli->prepare("INSERT INTO project1(title,description,image)VALUES(?,?,?)"))) {
                    echo "Prepare failed(" . $mysqli->errno . ")" . $mysqli->error;
                    die;
                }

                if (!($stmt->bind_param("sss", $title, $description, $image))) {
                    echo "Binding Failed(" . $mysqli->errno . ")" .  $mysqli->error;
                    die;
                }

                if ($stmt->execute()) {
                    header("Location:1-Project-table.php");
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
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">

    <title>Add Project</title>

    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>

    <script>
        $(document).ready(function() {

            $("#btnsubmit").click(function() {

                if ($("#title").val().trim() == "") {
                    alert("Please Enter Project Name!!");
                    return false;
                }

                if ($.isNumeric($("#title").val())) {
                    alert("Project Name Should be Alphabetic !!");
                    return false;
                }

                if ($("#title").val().length < 5) {
                    alert("Name must be at least 5 characters!!");
                    return false;
                }

                if ($("#description").val().trim() == "") {
                    alert("Please Enter Project Description!!");
                    return false;
                }

                if ($("#description").val().length < 30) {
                    alert("Description must be at least 30 characters!!");
                    return false;
                }

                if ($.isNumeric($("#description").val())) {
                   alert("Description must be alphabetic!");
                   return false;
                }

                if ($("#image").val() == "") {
                    alert("Please Select an Image!!");
                    return false;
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

                        <h4 class="mb-0">Add Project</h4>

                    </div>

                    <div class="card-body">

                        <form action="2-Add-project.php" method="post" enctype="multipart/form-data">

                            <div class="form-group">
                                <label class="font-weight-bold">Title</label>
                                <input type="text" name="title" id="title"
                                    class="form-control"
                                    placeholder="Enter Project Title" required>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Description</label>
                                <input type="text" name="description" id="description"
                                    class="form-control"
                                    placeholder="Enter Project Description" required>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Project Image</label>
                                <input type="file" name="image" id="image"
                                    class="form-control-file" required>
                            </div>

                            <button type="submit" name="submit" id="btnsubmit"
                                class="btn btn-success btn-block btn-lg font-weight-bold">Submit Project</button>
                        </form>

                        <div class="text-center mt-4">

                            <a href="1-Project-table.php" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Back to Table
                            </a>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>