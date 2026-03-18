<?php
$mysqli = new mysqli('localhost', 'hachikouser', 'hachikopass', 'db-2026');
if ($mysqli->connect_errno) {
    echo 'Failed to connect to Mysql:' . $mysqli->connect_error;
    die;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (!($stmt = $mysqli->prepare("DELETE FROM project WHERE id = ?"))) {
        echo "Prepare Failed:(" . $mysqli->errno . ")" . $mysqli->error;
        die;
    } 

    if (!($stmt->bind_param("i", $id))) {
        echo "Binding Failed:(" . $mysqli->errno . ")" . $mysqli->error;
        die;
    }

    if ($stmt->execute()) {
        header("Location:Website.php");
        die;
    }
}
?>