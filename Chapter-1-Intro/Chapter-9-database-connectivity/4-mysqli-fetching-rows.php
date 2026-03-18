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

  // $res = $mysqli->query("Select id from test");

  // Removes all rows and columns from the Student table.
  $res = $mysqli->query("Select * from student");

  // Iterate rows from $res object
  for($row_nc = $res->num_rows-1; $row_nc>=0 ;$row_nc--)
  {
    $row = $res->fetch_assoc();
    echo 'id = '.$row['id']," | Name = ".$row['name']." | Fee = ".$row ['fee']." | Branch = ".$row['branch']."<br/>";

    // $row = $res->fetch_row();
    // echo 'id = '.$row[0]."<br/>";
  }
    

  ?>