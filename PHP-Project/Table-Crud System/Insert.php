<?php
$mysqli = new mysqli('localhost','root','','table1');
if($mysqli->connect_errno){
    die;
}

if(isset($_POST['submit'])){
    $name    = $_POST['name'];
    $college = $_POST['college'];  
    $branch  = $_POST['branch'];
    $fee     = $_POST['fee'];
    $gender  = $_POST['gender'];

    $query = "INSERT INTO student(name,college,branch,fee,gender)
              VALUES('$name','$college','$branch','$fee','$gender')";

    if($mysqli->query($query)){
        header("Location: StudentTable.php");
        exit();
    }
}   

?>
<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
 
<body class="bg-secondary">
<div class="container mt-5">
<div class="card col-md-6 mx-auto">

<div class="card-header bg-primary text-white text-center">
<h4>Add Student Details</h4>
</div>

<div class="card-body"> 
<form method="post">

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>College</label>
<input type="text" name="college" class="form-control" required>
</div>

<div class="mb-3">
    <label>Branch</label>
    <select name="branch" class="form-control" required>
        <option value="">Select</option>

<option>CSE</option>
<option>ME</option>
<option>IT</option>
<option>CE</option>
<option>EE</option>
</select></div>

<div class="mb-3">
<label>Fee</label>
<input type="number"name="fee" class="form-control" required>
</div>

<div class="mb-3">
<label>Gender</label><br>

<input type="radio" name="gender" value="Male" > Male
<input type="radio" name="gender" value="Female"> Female

</div>

<button type="submit" name="submit" class="btn btn-success">Save</button>
<a href="StudentTable.php" class="btn btn-secondary">Back</a>

</form>
</div>
</div>
</div>
</body>
</html>
