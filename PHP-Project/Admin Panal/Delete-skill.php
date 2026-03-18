<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    die;
}

 
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (!($stmt = $mysqli->prepare("DELETE FROM skill2 WHERE id = ?"))) {
        echo "Prepare Failed:(" . $mysqli->errno . ")" . $mysqli->error;
        die;
    }
    if (!($stmt->bind_param("i", $id))) {
        echo "Binding Failed:(" . $mysqli->errno . ")" . $mysqli->errno;
        die;
    }

    if ($stmt->execute()) {
        header("Location:Skill-table.php");
        die;
    }
}
