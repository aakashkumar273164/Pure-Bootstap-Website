<?php

 session_start();

$mysqli = new mysqli("localhost", "root", "", "db-1");

if ($mysqli->connect_errno) {
    echo 'Connection Failed:' . $mysqli->connect_error;
    die;
}

if (isset($_POST['submit'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT * FROM users WHERE email = ? and password = ?");

    $stmt->bind_param("ss", $email, $password);

    $stmt->execute();

    $result = $stmt->get_result();
     $result->num_rows;

    if ($result->num_rows > 0) {
        $_SESSION['loggedIn'] = true;
        header("Location: index1.php");
    } else {
        echo "<script>alert(Please Enter Currect email and password');</script>";
    }

    $stmt->close();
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
        $(document).ready(function() {
            $("#submit").click(function() {

                if ($("#email").val() == "") {
                    alert("Please Enter Your Email ID!!");
                    return false;
                }
                 
                if (($("#email").val().indexOf('.') - $('#email').val().indexOf('@')) < 2) {
                    alert("Please Enter a Valid Email!!");
                    return false;
                }

                if ($("#password").val() == "") {
                    alert("Please Enter Your Password!!");
                    return false;
                }

                if ($("#password").val().length < 6) {
                    alert("Password must be at least 6 characters!!");
                    return false;
                }

            });
        });
    </script> 
</head>

<body style="height:100vh;background:linear-gradient(to right,#5bc0de,#8e2de2);">

    <div class="container h-100 d-flex justify-content-center align-items-center">

        <div class="card shadow p-4" style="width:400px;">

            <h4 class="text-center font-weight-bold mb-5 text-info">Login Here</h4>

            <form method="POST">

                <div class="form-group">
                    <label>Email or Phone</label>
                    <input type="text" name="email" id="email" class="form-control" placeholder="Enter Your Email ID" autocomplete="off">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="Please Enter Your Password" autocomplete="new-password">
                </div>

                <div class="btn-link" type="submit" name="btnsubmit" id="btnsubmit">Forgot Password</div>
                <hr>

                <button type="submit" name="submit" id="submit" class="btn btn-block bg-info">Log In</button>

                

            </form>

        </div>

    </div>

</body>

</html>