<?php

  // Problem Statement===>>> Mysqli Insert query using prepare statement with multiple values


  $mysqli = new mysqli('localhost','hachikouser','hachikopass','hachiko');

  if($mysqli->connect_errno)
  {
    echo 'Failed to connect to mysqli:'.$mysqli->connect_error;
    die;
  }
   // DML => Deals only with data of the table,
   // DDL => Deals only with structure of the table

  // DML => Create(INSERT)  Read(SELECT)  Update(UPDATE)  Delete(DELETE)
  // "UPDATE student SET name='Aakash' where id=1"
  
  if(!($stmt = $mysqli->prepare("INSERT INTO student(`name`,`fee`,`branch`)VALUES(?,?,?)")))
  {
    echo "Prepare failed:(".$mysqli->errno.") ".$mysqli->error;
    die;
  }

  $name = 'Subham';
  $fee = 10000;
  $branch = 'CSE';

  if(!$stmt->bind_param("sis",$name,$fee,$branch))  // "INSERT INTO test(id) VALUES($id)"
  {
    echo "Binding parameters failed:(".$mysqli->errno. ") ".$mysqli->error;
  }


  if(!$stmt->execute())
  {
    echo "Execution failed:(".$mysqli->errno.") ".$mysqli->error;
  }  
?>