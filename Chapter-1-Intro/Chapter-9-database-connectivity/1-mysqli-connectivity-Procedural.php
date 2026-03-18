<?php
// PHP - Extension [MYSQLI]
// => PROCEDURAL

// Retrieving database connection object
   
 $mysqli = mysqli_connect('localhost','root','','hachiko');

if($mysqli_connect_errno())
{   
  echo 'Failed to connect to MYSQL: ' .$mysqli_connect_error(); 
   die; 
}
// table se Record ko nikalta hai
 $res = mysqli_query($mysqli, "SELECT * FROM student"); 
 
$row = mysqli_fetch_assoc($res);

//branch ka column print karta hai 
echo $row['branch'];


 ?>