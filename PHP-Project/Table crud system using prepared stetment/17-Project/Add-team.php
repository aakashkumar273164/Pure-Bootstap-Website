<?php
$mysqli = new mysqli('localhost', 'hachikouser', 'hachikopass', 'db-2026');
if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['submit'])) {
        $name    = $_POST['name'];

        $description    = $_POST['description'];

        $icon1    = $_POST['icon1'];

        $icon2    = $_POST['icon2'];

        $icon3    = $_POST['icon3'];

        $image  = $_FILES['iamge']['name'];

        $imagetmp    = $_FILES['image']['tmp_name'];

        $uploads   = "uploads/" . $image;

        if (move_uploaded_file($imagetmp, $uploads)) {
            if (!($stmt = $mysqli->prepare("INSERT INTO team(name,description,image,icon1,icon2,icon3)VALUES(?,?,?,?,?,?)"))) {
                echo "prepare failed(" . $mysqli->errno . ")" . $mysqli->error;
                die;
            }

            if (!($stmt->bind_param("ssssss", $name, $description, $image, $icon1, $icon2, $icon3))) {
                echo "Binding failed(" . $mysqli->errno . ")" . $mysqli->error;
                die;
            }

            if ($stmt->execute()) {
                header("Location:Website.php");
                die;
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
    <link rel="title icon" type="image/png" href="./final-project/bs-img.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css"
        integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <title>Document</title>
</head>

<body class="bg-success ">

    <div class="container py-4">

        <div class="row justify-content-center">

            <div class="col-md-6">

                <div class="card">

                <div class="bg-primary text-white text-center">
                    <h4 class="mb-0">Add Team Member</h4>
                </div>

                <div class="card-body">
                    <form action="Add-team.php" method="post" enctype="multipart/form-data">
                    </form>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" id="name" class="form-control" required placeholder="Enter Team Member Name">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <input type="text" name="description" id="description" class="form-control" required placeholder="Enter description">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Image</label>
                    <input type="file" name="image" id="image" class="form-control" required placeholder="Upload Image">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Icon1</label>
                    <input type="text" name="icon1" id="icon1" class="form-control" required placeholder="Enter First Icon Class">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Icon2</label>
                    <input type="text" name="icon2" id="icon2" class="form-control" required placeholder="Enter Second Icon Class">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Icon3</label>
                    <input type="text" name="icon3" id="icon3" class="form-control" required placeholder="Enter Thard Icon Class">
                </div>

                <div class="d-grid mt-4">
                        <button type="submit" name="submit" id="btnsubmit" class="btn btn-success btn-lg">Submit</button>
                    </div>

                    </form>

                    <div class="text-center mt-3">
                        <a href="pure-website.php" class="btn btn-primary">Back</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>

</html>
                
                


               