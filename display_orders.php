<?php
include 'connection.php';
include "navigator_cust.php";
session_start();


if (!isset($_SESSION['id'])) {
    echo "You need to log in first!";
    exit;
}

$customer_id = $_SESSION['id'];


$sql = "
    SELECT orders.orderid, orders.quantity, orders.order_price, orders.date_of_order, orders.status, products.title, products.thumbnail
    FROM orders
    JOIN products ON orders.productid = products.id
    WHERE orders.customerid = $customer_id
    ORDER BY orders.date_of_order DESC
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Orders</title>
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
            opacity:0.8;
            background: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .orders-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        .order-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        .order-details {
            flex: 1;
            margin-left: 15px;
        }
        .order-details p {
            margin: 5px 0;
        }
        .order-status {
            font-size: 14px;
            padding: 5px 10px;
            border-radius: 4px;
        }
        .status-pending {
            background-color: #f39c12;
            color: #fff;
        }
        .status-shipped {
            background-color: #27ae60;
            color: #fff;
        }
        .status-delivered {
            background-color: #2980b9;
            color: #fff;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="orders-container">
        <h2>Your Orders</h2>
        
        <?php
        
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                
                $total_price = $row['order_price'];
                $order_status_class = '';
                
                
                switch ($row['status']) {
                    case 'Pending':
                        $order_status_class = 'status-pending';
                        break;
                    case 'Shipped':
                        $order_status_class = 'status-shipped';
                        break;
                    case 'Delivered':
                        $order_status_class = 'status-delivered';
                        break;
                }
                
                echo "
                <div class='order-item'>
                    <img src='{$row['thumbnail']}' alt='Product Image'>
                    <div class='order-details'>
                        <p><strong>Product:</strong> {$row['title']}</p>
                        <p><strong>Quantity:</strong> {$row['quantity']}</p>
                        <p><strong>Order Price:</strong> ₹{$total_price}</p>
                        <p><strong>Order Date:</strong> {$row['date_of_order']}</p>
                    </div>
                    <div class='order-status $order_status_class'>
                        {$row['status']}
                    </div>
                </div>
                ";
            }
        } else {
            echo "<div class='error'>No orders found!</div>";
        }
        ?>
        
    </div>

</body>
</html>
