<?php
$mysqli = new mysqli('localhost','root','','table1');
if($mysqli->connect_errno){
    die;
}

$id = $_GET['id'];
$res = $mysqli->query("SELECT * FROM student WHERE id=$id");
$row = $res->fetch_assoc();
 
if(isset($_POST['submit'])){
    $name    = $_POST['name'];
    $college = $_POST['college'];
    $branch  = $_POST['branch'];
    $fee     = $_POST['fee'];
    $gender  = $_POST['gender'];

    $query = "UPDATE student SET  name='$name',college='$college',branch='$branch',fee='$fee',gender='$gender' WHERE id=$id";

    if($mysqli->query($query)){
        header("Location:1-Table.php");
        exit();
    } 
}

?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary">
<div class="container mt-5">
<div class="card col-md-6 mx-auto">

<div class="card-header bg-warning text-center">
<h4>Edit Student Details</h4>
</div>

<div class="card-body">
<form method="post">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control"
value="<?= $row['Name'] ?>">
</div>

<div class="mb-3">
<label>College</label>
<input type="text" name="college" class="form-control"
value="<?= $row['College'] ?>">
</div>

<div class="mb-3">
<label>Branch</label>
<select name="branch" class="form-control">
<option value="CSE"  <?= $row['Branch']=="CSE"?"selected":"" ?>>CSE</option>
 <option value="ME"  <?= $row['Branch']=="ME" ?"selected":"" ?>>ME</option>
 <option value="IT"  <?= $row['Branch']=="IT" ?"selected":"" ?>>IT</option>
 <option value="CE"  <?= $row['Branch']=="CE" ?"selected":"" ?>>CE</option>
 <option value="EE"  <?= $row['Branch']=="EE" ?"selected":"" ?>>EE</option>
</select>
</div>

<div class="mb-3">
<label>Fee</label>
<input type="number" name="fee" class="form-control"
value="<?= $row['Fee'] ?>">
</div>

<div class="mb-3">
    <label>Gender</label>
    <br>
    <input type="radio" name="gender" value="Male"
    <?= $row['Gender']=="Male"?"checked":"" ?>>
     Male<input type="radio" name="gender" value="Female"
     <?= $row['Gender']=="Female"?"checked":"" ?>> Female</div>

<button type="submit" name="submit" class="btn btn-success">Update</button>
<a href="1-Table.php" class="btn btn-secondary">Back</a>

</form>
</div>
</div>
</div>
</body>
</html>
