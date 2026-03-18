<?php
$mysqli = new mysqli('localhost', 'hachikouser', 'hachikopass', 'db-2026');
if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $icon = $_POST['icon'];

    if (!($stmt = $mysqli->prepare("INSERT INTO skill1 (title,description,icon)VALUES(?,?,?)"))){
        echo "Failed Prepare:(" . $mysqli->errno . ")" . $mysqli->error;
        die;
    }

    if (!($stmt->bind_param("sss", $title, $description, $icon))) {
        echo "Binding Failed:(" . $mysqli->errno . ")" . $mysqli->error;
        die;
    }

    if ($stmt->execute())
        {
            header("Location:Website.php");
            die;
        }
        else
            {
                echo "Failed Execution:" . $stmt->error;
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
                    <div class=" bg-primary text-white text-center">
                        <h4 class="mb-0">Add Skill</h4>
                    </div>
                    <div class="card-body">
                        <form action="add-skill.php" method="post">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title</label>
                        <input type="text" name="title" id="title" class="form-control" required placeholder="Enter Title Name">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" id="description" class="form-control" required placeholder="Enter Description">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Icon</label>
                        <input type="text" name="icon" id="icon" class="form-control" required placeholder="Enter Icon class Name">
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" name="submit" id="btnsubmit" class="btn btn-success btn-lg">Submit</button>
                    </div>
                    </form>

                    <div class="text-center mt-3">
                        <a href="Website.php" class="btn btn-primary">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>