<?php
$mysqli = new mysqli('localhost','root','','table1');
if($mysqli->connect_errno){
    die;
}


    $id = $_GET['id'];

    $sql = "DELETE FROM student WHERE id= $id"; 
     
    if($mysqli->query($sql)){ 
        header("Location:1-Table.php");
        exit();
    }   
    else{
        echo "Error deleting record: " . $mysqli->error;
    }
?>
