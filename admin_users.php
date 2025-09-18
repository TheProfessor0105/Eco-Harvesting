<?php
include 'connection.php';
include 'navigator_admin.php';

// Check if the user is an admin (you can adjust this condition based on your user system)
$sql = "SELECT * FROM user";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>
    <h2>All Users</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        // Display the products in a table
        echo "<table>";
        echo "<tr><th>User ID</th><th>Password</th><th>Role</th>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['userid'] . "</td>";
            echo "<td>" ."****". "</td>";
            // echo "<td>" . $row['description'] . "</td>";
            echo "<td>" . $row['role'] . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No products found.</p>";
    }
    ?>

</body>
</html>
