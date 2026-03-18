<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit'])) {
        $percentage  = $_POST['percentage'];
        $course      = trim($_POST['course']);
        $color       = trim($_POST['color']);
        $width       = $_POST['width'];

        if (!($stmt = $mysqli->prepare("INSERT INTO progress1(percentage,course,color,width) VALUES (?,?,?,?)"))) {
            echo "Prepare failed:(" . $mysqli->errno . ")" . $mysqli->error;
            die;
        }

        if (!($stmt->bind_param("issi", $percentage, $course, $color, $width))) {
            echo "Binding parameters failed:(" . $mysqli->errno . ")" . $mysqli->error;
            die;
        }

        if ($stmt->execute()) {
            header("Location:Progress-table.php");
            exit();
        } else {
            echo "Execution failed:" . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="title icon" type="image/png" href="./final-project/bs-img.png">

<!-- Bootstrap 4 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
<title>Add Progress</title>

<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
<script>
$(document).ready(function() {
    $("#btnsubmit").click(function() {
        if ($("#percentage").val() == "" || $("#percentage").val() < 0 || $("#percentage").val() > 100) {
            alert("Please enter a valid percentage (0-100)!");
            return false;
        }
        if ($("#course").val().trim() == "") {
            alert("Please enter course name!");
            return false;
        }

        if ($.isNumeric($("#course").val())) {
            alert("course must be alphabetic!");
            return false;
                }

        if ($("#color").val().trim() == "") {
            alert("Please enter course color!");
            return false;
        }

         if ($.isNumeric($("#color").val())) {
            alert("color must be alphabetic!");
            return false;
                }
        if ($("#width").val() == "" || $("#width").val() < 0) {
            alert("Please enter a valid width!");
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
                    <h4 class="mb-0">Add Progress</h4>
                </div>

                <div class="card-body">
                    <form action="Add-progress.php" method="post">

                        <div class="form-group">
                            <label class="font-weight-bold">Percentage</label>
                            <input type="number" name="percentage" id="percentage" class="form-control"
                                placeholder="Enter Knowing Percentage About Course" min="0" max="100" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Course</label>
                            <input type="text" name="course" id="course" class="form-control"
                                placeholder="Enter Course Name" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Color</label>
                            <input type="text" name="color" id="color" class="form-control"
                                placeholder="Enter Representing Course Color Name" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Width</label>
                            <input type="number" name="width" id="width" class="form-control"
                                placeholder="Enter Course Representing Width" min="0" required>
                        </div>

                        <button type="submit" name="submit" id="btnsubmit" class="btn btn-success btn-block btn-lg font-weight-bold">
                            Submit Progress
                        </button>
                    </form>
                </div>

                <div class="text-center mt-3 mb-3">
                    <a href="Progress-table.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Table
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
