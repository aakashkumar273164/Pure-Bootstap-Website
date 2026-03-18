<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {

    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $icon        = trim($_POST['icon']);

    if (!($stmt = $mysqli->prepare("INSERT INTO skill2(title, description, icon) VALUES (?, ?, ?)"))) {
        echo "Prepare failed: (" . $mysqli->errno . ") " . $mysqli->error;
        die;
    }

    if (!($stmt->bind_param("sss", $title, $description, $icon))) {
        echo "Binding Failed: (" . $mysqli->errno . ") " . $mysqli->error;
        die;
    }

    if ($stmt->execute()) {
        header("Location: Skill-table.php");
        exit();
    } else {
        echo "Execution Failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Skill</title>

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>

    <script>
        $(document).ready(function () {
            $("#btnsubmit").click(function () {

                if ($("#title").val().trim() == "") {
                    alert("Please Enter Skill Title!");
                    return false;
                }
                if ($("#title").val().length < 5) {
                    alert("Title must be at least 5 characters!");
                    return false;
                }
                if ($.isNumeric($("#title").val())) {
                    alert("Title must be alphabetic!");
                    return false;
                }

                if ($("#description").val().trim() == "") {
                    alert("Please Enter Skill Description!");
                    return false;
                }
                if ($("#description").val().length < 30) {
                    alert("Description must be at least 30 characters!");
                    return false;
                } 

               if ($.isNumeric($("#description").val())) {
                   alert("Description must be alphabetic!");
                   return false;
                }


                if ($("#icon").val().trim() == "") {
                    alert("Please Enter Icon Class!");
                    return false;
                }
                if ($.isNumeric($("#icon").val())) {
                    alert("Icon class must be alphabetic!");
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

                    <div class="card-header bg-primary text-white text-center rounded-top">
                        <h4 class="mb-0">Add Skill</h4>
                    </div>

                    <div class="card-body">
                        <form action="Add-skill.php" method="post">

                             <div class="form-group">
                                <label class="font-weight-bold">Title</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    placeholder="Enter Skill Title">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Description</label>
                                <input type="text" name="description" id="description" class="form-control"
                                    placeholder="Enter Skill Description">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Icon</label>
                                <input type="text" name="icon" id="icon" class="form-control"
                                    placeholder="Enter Icon Class Name">
                            </div>

                            <button type="submit" name="submit" id="btnsubmit"
                                class="btn btn-success btn-block btn-lg font-weight-bold">Submit Skill</button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="Skill-table.php" class="btn btn-outline-primary">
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
