<?php

  // Problem Statement===>>> Mysqli Select query using prepare statement with Multiple values


  $mysqli = new mysqli('localhost','hachikouser','hachikopass','hachiko');

  if($mysqli->connect_errno)
  {
    echo 'Failed to connect to MySQL:'.$mysqli->connect_error;
    die;
  }

  if(!($stmt = $mysqli->prepare("SELECT * FROM student WHERE fee > ?")))
  {
    echo "Prepare failed:(".$mysqli->errno.") ".$mysqli->error;
    die;                                                            
  }

  $fee = 5000;

  if(!$stmt->bind_param("i",$fee))
  {
    echo "Binding parameters failed:(".$mysqli->errno.") ".$mysqli->error;
  }

  if(!$stmt->execute())
  {
    echo "Execution failed:(".$mysqli->errno.") ".$mysqli->error; 
  }

  $res = $stmt->get_result();

  $i=1;
  while($row = $res->fetch_assoc())
  {
    echo $i++. '&nbsp;'.$row['name'].'&nbsp;'.$row['branch'].'<br/>';
  }

  $stmt->close();

  $mysqli->close();
?>