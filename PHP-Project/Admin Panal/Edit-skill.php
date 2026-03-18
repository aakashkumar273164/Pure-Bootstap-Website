<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    die;
}

$row = [];
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $mysqli->prepare("SELECT * FROM skill2 WHERE ID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "Record not found";
        exit;
    }
} else {
    echo "ID not found";
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $id = $_POST['id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $icon = trim($_POST['icon']);

    $stmt = $mysqli->prepare("UPDATE skill2 SET Title=?, Description=?, Icon=? WHERE ID=?");
    $stmt->bind_param("sssi", $title, $description, $icon, $id);
    if ($stmt->execute()) {
        header("Location: Skill-table.php");
        exit;
    } else {
        echo "Edit failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Skill</title>

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>

    <script>
        $(document).ready(function() {
            $("#btnsubmit").click(function() {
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
                        <h4 class="mb-0">Edit Skill</h4>
                    </div>

                    <div class="card-body bg-white">

                        <form action="Edit-skill.php?id=<?= $row['ID'] ?>" method="post">
                            <input type="hidden" name="id" value="<?= $row['ID'] ?>">

                            <div class="form-group">
                                <label class="font-weight-bold">Title</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="<?= htmlspecialchars($row['Title']) ?>" placeholder="Enter Skill Title">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Description</label>
                                <input type="text" name="description" id="description" class="form-control"
                                    value="<?= htmlspecialchars($row['Description']) ?>" placeholder="Enter Skill Description">
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold">Icon</label>
                                <input type="text" name="icon" id="icon" class="form-control"
                                    value="<?= htmlspecialchars($row['Icon']) ?>" placeholder="Enter Icon Class Name">
                            </div>

                            <button type="submit" name="submit" id="btnsubmit"
                                class="btn btn-success btn-block btn-lg font-weight-bold mt-3">Edit Skill</button>

                            <div class="text-center mt-3">
                                <a href="Skill-table.php" class="btn btn-primary">
                                    <i class="fas fa-arrow-left mr-1"></i> Back
                                </a>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>