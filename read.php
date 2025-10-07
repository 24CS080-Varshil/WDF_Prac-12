<?php
include 'dbconnection.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM inputs WHERE id=$id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "No record found";
        exit();
    }
} else {
    echo "ID not provided";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read</title>
    <link rel="stylesheet" href="style_read.css">
</head>
<body>
    <h1>Read User Data</h1>
    <div class="data">
        <p><strong>First Name:</strong> <?php echo $row['firstname']; ?></p>
        <p><strong>Last Name:</strong> <?php echo $row['lastname']; ?></p>
        <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
        <p><strong>Mobile Number:</strong> <?php echo $row['mobile_number']; ?></p>
    </div>
    <a href="Display.php">Back to Dashboard</a>
</body>
</html>