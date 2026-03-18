<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');

if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}

$row = [];
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $mysqli->prepare("SELECT * FROM team1 WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
    } else {
        echo "Record not found";
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    $id          = $_POST['id'];
    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);
    $icon        = trim($_POST['icon']);
    $icon2       = trim($_POST['icon2']);
    $icon3       = trim($_POST['icon3']);
    $old_image   = $_POST['old_image'];

    if (!empty($_FILES['image']['name'])) {
        $image    = time() . "_" . $_FILES['image']['name'];
        $imagetmp = $_FILES['image']['tmp_name'];
        $uploads  = "uploads/" . $image;
        move_uploaded_file($imagetmp, $uploads);
    } else {
        $image = $old_image;
    }

    $stmt = $mysqli->prepare("UPDATE team1 SET name=?, description=?, image=?, icon=?, icon2=?, icon3=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $description, $image, $icon, $icon2, $icon3, $id);
    if ($stmt->execute()) {
        header("Location:Team-table.php");
        exit;
    } else {
        echo "Update failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Team Member</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">

<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>
<script>
$(document).ready(function() {
    $("#btnsubmit").click(function() {
        if ($("#name").val().trim() == "") { alert("Please Enter Name"); return false; }
        if ($("#name").val().length < 3) { alert("Name must be at least 3 characters"); return false; }
        if ($.isNumeric($("#name").val())) { alert("Name must be alphabetic"); return false; }

        if ($("#description").val().trim() == "" || $("#description").val().length < 30) {
            alert("Description must be at least 30 characters"); return false;
        }

        if ($("#icon").val().trim() == "" || $("#icon2").val().trim() == "" || $("#icon3").val().trim() == "") {
            alert("Please enter all icon classes"); return false;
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
                    <h4 class="mb-0">Edit Team Member</h4>
                </div>

                <div class="card-body">

                    <form action="Edit-team.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">
                        <input type="hidden" name="old_image" value="<?php echo $row['Image']; ?>">

                        <div class="form-group">
                            <label class="font-weight-bold">Name</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="<?php echo htmlspecialchars($row['Name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Description</label>
                            <input type="text" name="description" id="description" class="form-control"
                                value="<?php echo htmlspecialchars($row['Description']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Image</label>
                            <input type="file" name="image" id="image" class="form-control-file">
                            <?php if(!empty($row['Image'])): ?>
                                <img src="uploads/<?php echo $row['Image']; ?>" width="120" class="mt-2 img-thumbnail rounded">
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Icon 1</label>
                            <input type="text" name="icon" id="icon" class="form-control"
                                value="<?php echo htmlspecialchars($row['Icon']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Icon 2</label>
                            <input type="text" name="icon2" id="icon2" class="form-control"
                                value="<?php echo htmlspecialchars($row['Icon2']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Icon 3</label>
                            <input type="text" name="icon3" id="icon3" class="form-control"
                                value="<?php echo htmlspecialchars($row['Icon3']); ?>" required>
                        </div>

                        <button type="submit" name="submit" id="btnsubmit"
                            class="btn btn-success btn-block btn-lg font-weight-bold">Update Team Member</button>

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
