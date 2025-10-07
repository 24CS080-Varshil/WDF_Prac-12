<?php
include 'dbconnection.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $mobile_number = $_POST['mobile_number'];

    $sql = "INSERT INTO inputs (firstname, lastname, email, mobile_number) VALUES ('$firstname', '$lastname', '$email', '$mobile_number')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        header("Location: Display.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Users</title>
    <link rel="stylesheet" href="style_addlogin.css">
</head>
<body>
    <h2>Add New User</h2>
   
    <form method="post">
        <input type="text" id="fname" name="firstname" placeholder="First Name" required>
        <input type="text" id="lname" name="lastname" placeholder="Last Name" required>
        <input type="email" id="email" name="email" placeholder="Email" required>
        <input type="number" name="mobile_number" id="mobile_number" placeholder="Mobile No." required>
        <input type="submit" value="Add User">
    </form>
</body>
</html>