<?php
$mysqli = new mysqli('localhost','root','','table1');
if($mysqli->connect_errno){
    die;
}


    $id = $_GET['id'];

    $sql = "DELETE FROM student WHERE id= $id"; 
    
    if($mysqli->query($sql)){ 
        header("Location:StudentTable.php");
        exit();
    }   
    else{
        echo "Error deleting record: " . $mysqli->error;
    }
?>
