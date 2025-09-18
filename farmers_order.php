<?php
include 'connection.php';
include "navigator_farm.php";
session_start();


if (!isset($_SESSION['id'])) {
    echo "<div class='error'>Please log in as a farmer to view your orders.</div>";
    exit;
}

$farmer_id = $_SESSION['id']; 

$sql = "
    SELECT orderid, customerid, quantity, order_price, date_of_order, status
    FROM orders
    WHERE farmerid = $farmer_id
    ORDER BY date_of_order DESC
";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Orders</title>
    <style>
        body{
            background-image:url("bg.jpg");
            background-size:cover;
            background-position:center;
        }
        </style>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            /* padding: 20px; */
        }
        .orders-container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .orders-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }
        .orders-table th, .orders-table td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .orders-table th {
            background-color: #f2f2f2;
        }
        .status-pending {
            color: orange;
        }
        .status-completed {
            color: green;
        }
        .status-cancelled {
            color: red;
        }
    </style>
</head>
<body>

<div class="orders-container">
    <h2>Your Orders</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        echo "<table class='orders-table'>";
        echo "<tr><th>Order ID</th><th>Customer ID</th><th>Quantity</th><th>Order Price</th><th>Date</th><th>Status</th></tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            $status_class = '';
            switch ($row['status']) {
                case 'Pending':
                    $status_class = 'status-pending';
                    break;
                case 'Completed':
                    $status_class = 'status-completed';
                    break;
                case 'Cancelled':
                    $status_class = 'status-cancelled';
                    break;
            }

            echo "<tr>";
            echo "<td>{$row['orderid']}</td>";
            echo "<td>{$row['customerid']}</td>";
            echo "<td>{$row['quantity']}</td>";
            echo "<td>₹{$row['order_price']}</td>";
            echo "<td>{$row['date_of_order']}</td>";
            echo "<td class='{$status_class}'>{$row['status']}</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>No orders found for your products.</p>";
    }
    ?>

</div>

</body>
</html>
