<?php
$mysqli = new mysqli("localhost","hachikouser","hachikopass","db-2026");

if($mysqli->connect_errno){
    die("Connection Failed: " . $mysqli->connect_error);
}

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $stmt = $mysqli->prepare("INSERT INTO contact_tab (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if($stmt->execute()){
        echo "<script>alert('Message Sent Successfully');</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Section</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

</head>
<body class="bg-light">

<section class="p-5">
<div class="container">

<div class="row">
<div class="col-lg-12 text-center mb-4">
<h1 class="text-warning display-4">Contact Us</h1>
<p class="lead text-secondary">Fill the form and data will go to database</p>
</div>
</div>

<div class="row justify-content-center">
<div class="col-lg-6">

<form method="POST">

<div class="form-group">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="form-group">
<label>Message</label>
<textarea name="message" class="form-control" rows="4" required></textarea>
</div>

<button type="submit" name="submit" class="btn btn-warning btn-block">
Submit
</button>

</form>

</div>
</div>

</div>
</section>

</body>
</html>
