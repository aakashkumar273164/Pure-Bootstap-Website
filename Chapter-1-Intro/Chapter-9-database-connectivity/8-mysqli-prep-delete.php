<?php
// Problem Statement===>>> Mysqli DELETE query using prepare statement with Multiple values

  $mysqli = new mysqli('localhost', 'hachikouser', 'hachikopass', 'hachiko');

  if($mysqli->connect_errno)
  {
    echo 'Failed to connect to MySQL:'.$mysqli->connect_error;
    die;
  }


  // DELETE from student where fee>15000 and fee<35000;
  // DELETE from student where fee between 15000 and 35000;
  // DELETE from student where fee> ? and fee < ?;


//if(!($stmt = $mysqli->prepare("DELETE from student where fee> ? and fee < ? ")))
//{
//echo "Prepare failed:(".$mysqli->errno.") ".$mysqli->error;
//}


if(!($stmt = $mysqli->prepare("DELETE from student where fee between ? and ? ")))
{
echo "Prepare failed:(".$mysqli->errno.") ".$mysqli->error;
}

  $lb = 15000;
  $ub = 35000;


  if(!$stmt->bind_param("ii",$lb,$ub)) 
  {
    echo "Binding parameters failed:(".$mysqli->errno.") ".$mysqli->error;

  }


  if(!$stmt->execute())
  {
    echo "Execution failed:(".$mysqli->errno.") ".$mysqli->error;
  }
?>