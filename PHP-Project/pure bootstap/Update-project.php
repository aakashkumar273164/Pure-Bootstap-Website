<?php
$mysqli = new mysqli('localhost', 'hachikouser', 'hachikopass', 'db-2026');
if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}
 
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if (!($stmt = $mysqli->prepare("SELECT * FROM project WHERE id = ?"))) {
        echo "Failed Prepared(" . $mysqli->errno . ")" . $mysqli->error;
        die;
    }

    if (!($stmt->bind_param("i", $id))) {
        echo "Failed binding(" . $mysqli->errno . ")" . $mysqli->error;
    }

    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows >  0) {
        $row = $res->fetch_assoc();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit'])) {
        $id            = $_POST['id'];
        $title         = $_POST['title'];
        $description   = $_POST['description'];
        $image         = $_FILES['image']['name'];
        $imagetmp      = $_FILES['image']['tmp_name'];

        if (!(empty($_FILES['image']['name']))) {
            $uploads = "uploads/" . $image;
            move_uploaded_file($imagetmp, $uploads);
            if (!($stmt = $mysqli->prepare("UPDATE project SET title = ?,description = ?,image = ? WHERE id = ? "))) {
                echo "Prepare Failed(" . $mysqli->errno . ")" . $mysqli->error;
                die;
            }

            if (!($stmt->bind_param("sssi", $title, $description, $image, $id))) {
                echo "Binding failed(" . $mysqli->errno . ")" . $mysqli->error;
                die;
            }
        } else {
            if (!($stmt = $mysqli->prepare("UPDATE project SET title = ?, description = ? WHERE id = ? "))) {
                echo "Prepare Failed(" . $mysqli->errno . ")" . $mysqli->error;
                die;
            }

            if (!($stmt->bind_param("ssi", $title, $description, $id))) {
                echo "Binding Failed(" . $mysqli->errno . ")" . $mysqli->error;
                die;
            }
        }

        if ($stmt->execute()) {
            header("Location:Website.php");
        } else {
            echo "Failed(" . $mysqli->errno . ")" . $mysqli->error;
            die;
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

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <title>Document</title>
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">

                    <div class="bg-primary text-white text-center">
                        <h4 class="mb-0">Update Project</h4>
                    </div>

                    <div class="card-body">
                        <form action="Update-project.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Title</label>
                                <input type="text" name="title" id="title" class="form-control" value="<?php echo $row['Title']; ?> " required placeholder="Enter Title Name">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Description</label>
                                <input type="text" name="description" id="description" class="form-control" value="<?php echo $row['Description']; ?> " required placeholder="Enter Description">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Image</label>
                                <input type="file" name="image" id="image" class="form-control" value="<?php echo $row['Image']; ?>" placeholder="Upload Image">
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="submit" id="btnsubmit" class="btn btn-success btn-lg">Submit</button>
                            </div>
                            <div class="text-center mt-3">
                                <a href="Website.php" class="btn btn-primary">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>