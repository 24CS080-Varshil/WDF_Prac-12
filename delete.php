<?php
include 'dbconnection.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM inputs WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
        header("Location: Display.php");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $conn->close();
} else {
    echo "ID not provided";
    exit();
}  
?>
