<?php

  // Problem Statement===>>> Mysqli SELECT query using prepare statement with Multiple values

  $mysqli = new mysqli('localhost', 'hachikouser', 'hachikopass', 'hachiko');

  if($mysqli->connect_errno)
  {
    echo 'Failed to connect to MySQL:'.$mysqli->connect_error;
    die;
  }


//   $res = $mysqli->query("SELECT * from student WHERE name LIKE '%a_'");
//   $res = $mysqli->query("SELECT * from student WHERE name LIKE '%a_'");
//   $res = $mysqli->query("SELECT * from student WHERE name LIKE '%1'");
//   $res = $mysqli->query("SELECT * from student WHERE name LIKE '_a%a_'");
//   $res = $mysqli->query("SELECT * from student WHERE name LIKE 'r%' or branch LIKE '%c'");


  $res = $mysqli->query("SELECT * from student WHERE branch NOT IN ('ECE','MEC')");

  var_dump($res->fetch_all());

  // $stmt->close();

  $mysqli->close();
  
  
  
  



?>