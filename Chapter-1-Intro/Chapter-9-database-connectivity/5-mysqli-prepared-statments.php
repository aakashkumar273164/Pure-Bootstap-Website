 <?php
   // Problem Statement===>>>MySqli Insert query using prepare statement with single values

 
 // Retrieving database connection object
  $mysqli = new mysqli('localhost','root','','hachiko');

  // mysqli->connect_errno : Return errorno if any error in connection object 
  if($mysqli->connect_errno)
  {
    // mysqli->connect_error : Return if any error  message if any in connection object
    echo 'Failed to connect to MYSQL:'.$mysqli->connect_error;
    die;
  }
  
    //  Prepared statement, stage 1: prepare 
    if(!($stmt = $mysqli->prepare("INSERT INTO test(id) VALUES(?)")))
    {
        echo "Prepare failed:(".$mysqli->errno.") ".$mysqli->error;  


        
    }

    // Prepared statement, stage 2: bind $ execute 
    $id =3;
    if(!$stmt->bind_param("i",$id)) // INSERT INTO test(id) VALUES(?)"->bind_param("i",$id)
    {
        echo "Binding parameters failed: (".$mysqli->errno.") ".$mysqli->error;
    }

     if(!$stmt->execute())
     {
         echo "Execution failed:(".$mysqli->errno.") ".$mysqli->error;
     }

     $stmt->close();

     $mysqli->close();
     
     // $id=2
     // $name="Aakash"
     // "INSERT INTO test(id,name) VALUES(?,?)"->bind_param("is",$id,$name)
     // "INSERT INTO test(id,name) VALUES($id,$name)
     // i => integer
     // d => double
     // s => string
     // b => blob


  ?>