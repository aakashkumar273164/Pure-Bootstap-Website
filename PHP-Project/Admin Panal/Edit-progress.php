<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    die('Failed to connect to MySQL: ' . $mysqli->connect_error);
}

$row = [];

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $mysqli->prepare("SELECT * FROM progress1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $id          = $_POST['id'];
    $percentage  = $_POST['percentage'];
    $course      = trim($_POST['course']);
    $color       = trim($_POST['color']);
    $width       = $_POST['width'];

    $stmt = $mysqli->prepare("UPDATE progress1 SET Percentage = ?, Course = ?, Color = ?, Width = ? WHERE id = ?");
    $stmt->bind_param("issii", $percentage, $course, $color, $width, $id);

    if ($stmt->execute()) {
        header("Location: Progress-table.php");
        exit;
    } else {
        die("Failed: " . $mysqli->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Progress</title>

<!-- Bootstrap 4 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
<script>
$(document).ready(function(){
    $("#btnsubmit").click(function(){
        if ($("#percentage").val() == "" || $("#percentage").val() < 0 || $("#percentage").val() > 100){
            alert("Please enter a valid percentage (0-100)!");
            return false;
        }
        if ($("#course").val().trim() == ""){
            alert("Please enter course name!");
            return false;
        }
        if ($("#color").val().trim() == ""){
            alert("Please enter color!");
            return false;
        }
        if ($("#width").val() == "" || $("#width").val() < 0){
            alert("Please enter valid width!");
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
                    <h4 class="mb-0">Edit Progress Course</h4>
                </div>

                <div class="card-body">
                    <form action="Edit-progress.php" method="post">
                        <input type="hidden" name="id" value="<?php echo $row['id'] ?? ''; ?>">

                        <div class="form-group">
                            <label class="font-weight-bold">Percentage</label>
                            <input type="number" name="percentage" id="percentage" class="form-control"
                                value="<?php echo $row['Percentage'] ?? ''; ?>" min="0" max="100" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Course</label>
                            <input type="text" name="course" id="course" class="form-control"
                                value="<?php echo $row['Course'] ?? ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Color</label>
                            <input type="text" name="color" id="color" class="form-control"
                                value="<?php echo $row['Color'] ?? ''; ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Width</label>
                            <input type="number" name="width" id="width" class="form-control"
                                value="<?php echo $row['Width'] ?? ''; ?>" min="0" required>
                        </div>

                        <button type="submit" name="submit" id="btnsubmit" 
                            class="btn btn-success btn-block btn-lg font-weight-bold">
                            Update Progress
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="Progress-table.php" class="btn btn-primary">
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
