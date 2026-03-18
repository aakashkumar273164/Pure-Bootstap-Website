<?php
$mysqli = new mysqli("localhost", "root", "", "db-1");

if ($mysqli->connect_errno) {
    echo "Failed to connect to Mysql:" . $mysqli->connect_error;
    die;
}

$row = [];


if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $stmt = $mysqli->prepare("SELECT * FROM project1 WHERE ID=?");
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

    $id          = (int)$_POST['id'];
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $old_image   = $_POST['old_image'];

    $image = $old_image; 

    if (!empty($_FILES['image']['name'])) {
        $new_image = time() . "_" . $_FILES['image']['name'];
        $imagetmp = $_FILES['image']['tmp_name'];
        $uploads = "uploads/" . $new_image;

    if (move_uploaded_file($imagetmp, $uploads)) {
         $image = $new_image;
         if (!empty($old_image) && file_exists("uploads/" . $old_image)) {
         unlink("uploads/" . $old_image);
            }
        }
    }

    $stmt = $mysqli->prepare("UPDATE project1 SET Title=?, Description=?, Image=? WHERE ID=?");
    $stmt->bind_param("sssi", $title, $description, $image, $id);

    if ($stmt->execute()) {
        header("Location:1-Project-table.php");
        exit;
    } else {
        echo "Failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Project</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.slim.min.js"></script>

<script>
$(document).ready(function() {
    $("#btnsubmit").click(function() {
        var title = $("#title").val().trim();
        if(title == "") {
            alert("Please enter Title!");
            return false;
        }
        if($.isNumeric(title)) {
            alert("Title must be alphabetic!");
            return false;
        }
        if(title.length < 5) {
            alert("Title must be at least 5 characters!");
            return false;
        }

        var desc = $("#description").val().trim();
        if(desc == "") {
            alert("Please enter Description!");
            return false;
        }
        if($.isNumeric(desc)) {
            alert("Description must be alphabetic!");
            return false;
        }
        if(desc.length < 30) {
            alert("Description must be at least 30 characters!");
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
<h4 class="mb-0">Edit Project</h4>
</div>

<div class="card-body bg-white">
<form action="" method="post" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?php echo $row['ID']; ?>">
<input type="hidden" name="old_image" value="<?php echo $row['Image']; ?>">

<div class="form-group">
<label class="font-weight-bold">Title</label>
<input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($row['Title']); ?>" required>
</div>

<div class="form-group">
<label class="font-weight-bold">Description</label>
<input type="text" id="description" name="description" class="form-control" value="<?php echo htmlspecialchars($row['Description']); ?>" required>
</div>

<div class="form-group">
<label class="font-weight-bold">Project Image</label>
<input type="file" name="image" class="form-control-file">
<?php if(!empty($row['Image'])) { ?>
<img src="uploads/<?php echo $row['Image']; ?>" width="120" class="mt-2 img-thumbnail rounded">
<?php } ?>
</div>

<button type="submit" name="submit" id="btnsubmit" class="btn btn-success btn-lg btn-block mt-4 font-weight-bold">Update Project</button>

<div class="text-center mt-3">
<a href="1-Project-table.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back</a>
</div>

</form>
</div>
</div>

</div>
</div>
</div>

</body>
</html>
