<?php
  // PHP-MySQLi - Extension [MYSQLI]
  // => OOP

  // Retrieving database connection object
  $mysqli = new mysqli('localhost','root','','hachiko');
   
  // mysqli_connect_error($mysqli) : Return errorno if any error in connection object 
  if($mysqli->connect_errno)
  {                                     
    // mysqli_connect_error() : Return if any error  message if any in connection object
    echo 'Failed to connect to MYSQL:'.$mysqli->connect_error;
    die;
  }  
  
  // mysqli_query() : Returns the result set from the query
  $res = $mysqli->query("SELECT * from student");

  //mysqli_fetch_assoc(): Return the first row from result set in associative array form
  $row = $res->fetch_assoc();

  echo $row['name']. " " .$row['fee']. " " .$row['branch'];
 
 ?> 
