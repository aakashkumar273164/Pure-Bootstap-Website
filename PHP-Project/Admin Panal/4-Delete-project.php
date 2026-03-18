<?php
$mysqli = new mysqli('localhost', 'root', '', 'db-1');
if ($mysqli->connect_errno) {
    die('Failed to connect to Mysql:' . $mysqli->connect_error);
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $mysqli->prepare("SELECT Image FROM project1 WHERE ID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result(); 

    if ($res->num_rows > 0) {

        $row = $res->fetch_assoc();
        $imagePath = "uploads/" . $row['Image'];

        $stmt = $mysqli->prepare("DELETE FROM project1 WHERE ID=?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {

            if (!empty($row['Image']) && file_exists($imagePath)) {
                unlink($imagePath);
            }

            header("Location: 1-Project-table.php");
            exit();
        } else {
            echo "Delete failed";
        }

    } else {
        echo "Record not found";
    }

} else {
    echo "Invalid ID";
}
?>
