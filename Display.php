<?php
include 'dbconnection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DashBoard</title>
    <link rel="stylesheet" href="style_display.css">
</head>
<body>
    <h1>Welcome to the Dashboard</h1>
    <a href="addlogin.php">Add New User</a>
    <br><br>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Mobile Number</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM inputs";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["id"]. "</td><td>" . $row["firstname"]. "</td><td>" . $row["lastname"]. "</td><td>" . $row["email"]. "</td><td>" . $row["mobile_number"]. "</td><td><a href='read.php?id=" . $row["id"] . "' class='read_b'>Read</a> | <a href='update.php?id=" . $row["id"] . "' class='update_b'>Update</a> | <a href='delete.php?id=" . $row["id"] . "' class='delete_b'>Delete</a></td></tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No records found</td></tr>";
        }
        $conn->close();
        ?>
    </table>
    <script>
        const deleteButtons = document.querySelectorAll('.delete_b');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(event) {
                if(!confirm('Are you sure you want to delete this record?')) {
                    event.preventDefault();
                }
            });
        });
    </script>
</body>
</html>