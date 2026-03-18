<?php
$mysqli = new mysqli('localhost','root','','table1');
if($mysqli->connect_errno){
    die;
}
?>

<!DOCTYPE html> 
<html>
<head>
<title>Student Table</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-secondary">
<div class="container mt-4"> 

<a href="2-Insert.php" class="btn btn-dark">+ Add Stu dent</a>

<table class="table table-bordered table-info text-center">
<thead class="thead-dark">
<tr>
<th>ID</th>
<th>Name</th>
<th>College</th>
<th>Branch</th>
<th>Fee</th>
<th>Gender</th>
<th>Edit</th>
<th>Delete</th>
</tr>
</thead>
<tbody>

<?php
$stmt = $mysqli->prepare("SELECT * FROM student");
$stmt->execute();

$result = $stmt->get_result();

while($row = $result->fetch_assoc()){
echo "<tr>
  <td>{$row['ID']}</td>
  <td>{$row['Name']}</td>
  <td>{$row['College']}</td>
  <td>{$row['Branch']}</td>
  <td>{$row['Fee']}</td>
  <td>{$row['Gender']}</td>

  <td>
    <a href=\"3-Edit.php?id={$row['ID']}\" class=\"btn btn-warning btn-sm\">
      <i class=\"fas fa-edit\"></i>
    </a>
  </td>

  <td>
    <a href=\"4-Delete.php?id={$row['ID']}\"
       onclick=\"return confirm('Are you sure Delete this Record?')\"
       class=\"btn btn-danger btn-sm\">
      <i class=\"fas fa-trash\"></i>
    </a>
  </td>
</tr>";



}
$stmt->close();
  

