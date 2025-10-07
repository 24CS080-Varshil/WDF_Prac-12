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
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST['id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $mobile_number = $_POST['mobile_number'];

    $sql = "UPDATE inputs SET firstname='$firstname', lastname='$lastname', email='$email', mobile_number='$mobile_number' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
        header("Location: Display.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Record</title>
    <link rel="stylesheet" href="style_update.css">
</head>
<body>
    <h1>Update Record</h1>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <input type="text" name="firstname" value="<?php echo $row['firstname']; ?>" required>
        <input type="text" name="lastname" value="<?php echo $row['lastname']; ?>" required>
        <input type="email" name="email" value="<?php echo $row['email']; ?>" required>
        <input type="number" name="mobile_number" value="<?php echo $row['mobile_number']; ?>" required>
        <input type="submit" value="Update">
    </form>
</body>
</html>