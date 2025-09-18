<?php
include 'connection.php';
include 'navigator_admin.php';

// Fetch all orders
$sql = "SELECT * FROM orders";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Orders</title>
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
        form {
            display: inline;
        }
        .btn {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
        }
        .approve {
            background-color: #4CAF50;
            color: white;
        }
        .disapprove {
            background-color: #f44336;
            color: white;
        }
    </style>
</head>
<body>
    <h2>All Orders</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        // Display the orders in a table
        echo "<table>";
        echo "<tr>
                <th>Order ID</th>
                <th>Product ID</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Customer ID</th>
                <th>Farmer ID</th>
                <th>Status</th>
                <th>Date of Order</th>
                <th>Actions</th>
              </tr>";
        
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['orderid'] . "</td>";
            echo "<td>" . $row['productid'] . "</td>";
            echo "<td>₹" . $row['order_price'] . "</td>";
            echo "<td>" . $row['quantity'] . "</td>";
            echo "<td>" . $row['customerid'] . "</td>";
            echo "<td>" . $row['farmerid'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "<td>" . $row['date_of_order'] . "</td>";

            // Action buttons
            echo "<td>
                    <form method='POST' action='update_order_status.php'>
                        <input type='hidden' name='orderid' value='" . $row['orderid'] . "'>
                        <button type='submit' name='status' value='Completed' class='btn approve'>Approve</button>
                        <button type='submit' name='status' value='Cancelled' class='btn disapprove'>Disapprove</button>
                    </form>
                  </td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No orders found.</p>";
    }
    ?>

</body>
</html>
