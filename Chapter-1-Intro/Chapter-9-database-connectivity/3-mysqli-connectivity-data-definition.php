 <?php
 // Retrieving database connection object
  $mysqli = new mysqli('localhost','root','','hachiko');

  // mysqli->connect_errno : Return errorno if any error in connection object 
  if($mysqli->connect_errno)
  {
    // mysqli->connect_error : Return if any error  message if any in connection object
    echo 'Failed to connect to MYSQL:'.$mysqli->connect_error;
    die;
  }
  // If a table named already exists, it deletes it
  if(!$mysqli->query("DROP TABLE IF EXISTS TEST") ||

  // Create a new table with just one column
    !$mysqli->query("CREATE TABLE test(id INT)") ||
    
    // Inserts a row into the newly created table
    !$mysqli->query("INSERT INTO test(id) VALUES(1)"))
    {
        echo "Table Created failed :(".$mysqli->errno.")".$mysqli->error;
    }
    else
    {
        echo "Table Created $ Populated successfully";
    }

    

  ?>