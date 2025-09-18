<?php
include 'connection.php';
include "navigator_cust.php";
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $product_id = intval($_POST['product_id']);
    $customer_id = $_SESSION['id'];

    // Delete query
    $sql = "DELETE FROM cart WHERE userid = $customer_id AND productid = $product_id";
    if (mysqli_query($conn, $sql)) {
        echo "<div class='success'>Product removed from cart!</div>";
    } else {
        echo "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $customer_id = $_SESSION['id'];

    
    $sql = "
        SELECT cart.productid, cart.quantity, products.price 
        FROM cart
        JOIN products ON cart.productid = products.id
        WHERE cart.userid = $customer_id
    ";
    $result = mysqli_query($conn, $sql);

   
    while ($row = mysqli_fetch_assoc($result)) {
        $product_id = $row['productid'];
        $quantity = $row['quantity'];
        $price = $row['price'];
        $order_price = $quantity * $price;
        $date_of_order = date('Y-m-d H:i:s');
        
        
        $insert_order_sql = "
            INSERT INTO orders (farmerid, customerid, quantity, order_price, date_of_order, status,productid)
            VALUES (
                (SELECT farmerid FROM products WHERE id = $product_id),
                $customer_id,
                $quantity,
                $order_price,
                '$date_of_order',
                'Pending',
                '$product_id'
            )
        ";
        mysqli_query($conn, $insert_order_sql);
        
    }

    
    $clear_cart_sql = "DELETE FROM cart WHERE userid = $customer_id";
    if (mysqli_query($conn, $clear_cart_sql)) {
        echo "<div class='success'>Order placed successfully! Your cart is now empty.</div>";
    } else {
        echo "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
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
           
        }
        .cart-container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        .cart-container h2 {
            margin-bottom: 20px;
            text-align: center;
        }
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        .cart-item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
        }
        .cart-details {
            flex: 1;
            margin-left: 15px;
        }
        .cart-details p {
            margin: 5px 0;
        }
        .cart-actions form {
            display: inline-block;
        }
        .cart-actions button {
            padding: 8px 12px;
            background-color: #e74c3c;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .cart-actions button:hover {
            background-color: #c0392b;
        }
        .place-order-btn {
            background-color: #28a745;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            width: 100%;
            font-size: 18px;
        }
        .place-order-btn:hover {
            background-color: #218838;
        }
        .success, .error {
            text-align: center;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .success {
            color: green;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>
    <div class="cart-container">
        <h2>Your Cart</h2>
        <?php
        
        $customer_id = $_SESSION['id'];
        $sql = "
            SELECT cart.productid, cart.quantity, products.title, products.price, products.thumbnail 
            FROM cart
            JOIN products ON cart.productid = products.id
            WHERE cart.userid = $customer_id
        ";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $total_price = $row['price'] * $row['quantity'];
                echo "
                <div class='cart-item'>
                    <img src='{$row['thumbnail']}' alt='Product Image'>
                    <div class='cart-details'>
                        <p><strong>Product:</strong> {$row['title']}</p>
                        <p><strong>Price per unit:</strong> ₹{$row['price']}</p>
                        <p><strong>Quantity:</strong> {$row['quantity']}</p>
                        <p><strong>Total Price:</strong> ₹{$total_price}</p>
                    </div>
                    <div class='cart-actions'>
                        <form method='POST'>
                            <input type='hidden' name='product_id' value='{$row['productid']}'>
                            <button type='submit' name='delete'>Delete</button>
                        </form>
                    </div>
                </div>
                ";
            }
            echo "
            <form method='POST'>
                <button type='submit' name='place_order' class='place-order-btn'>Place Order</button>
            </form>
            ";
        } else {
            echo "<p>No products in cart!</p>";
        }
        ?>
    </div>
</body>
</html>
