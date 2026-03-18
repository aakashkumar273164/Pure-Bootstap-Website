<?php

  // Problem Statement===>>> Mysqli Update query using prepare statement with Multiple values

  $mysqli = new mysqli('localhost', 'hachikouser', 'hachikopass', 'hachiko');

  if($mysqli->connect_errno)
  {
    echo 'Failed to connect to MySQL:'.$mysqli->connect_error;
    die;
  }


  // UPDATE student SET fee = ? where id = ?
  // UPDATE student SET fee = 25000 where id = 2


  if(!($stmt = $mysqli->prepare("UPDATE student SET fee = ?, branch= ? where id = ? ")))
                               
  {
    echo "Prepare failed:(".$mysqli->errno.") ".$mysqli->error;
  }


  $id = 2;
  $fee = 25000;
  $branch = 'ECE';


  if(!$stmt->bind_param("isi",$fee,$branch,$id)) 
  {
    echo "Binding parameters failed:(".$mysqli->errno.") ".$mysqli->error;

  }


  if(!$stmt->execute())
  {
    echo "Execution failed:(".$mysqli->errno.") ".$mysqli->error;
  }
?>