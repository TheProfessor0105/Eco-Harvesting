<?php
include "navigator_cust.php";
include "connection.php";
?>
<?php
include 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $customer_id = $_SESSION['id']; 

    
    $check_sql = "SELECT * FROM cart WHERE userid = $customer_id AND productid = $product_id";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
       
        $update_sql = "UPDATE cart SET quantity = quantity + $quantity WHERE userid = $customer_id AND productid = $product_id";
        if (mysqli_query($conn, $update_sql)) {
            echo "<div class='success'>Product quantity updated in cart!</div>";
        } else {
            echo "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
        }
    } else {
        
        $insert_sql = "INSERT INTO cart (userid, productid, quantity) VALUES ($customer_id, $product_id, $quantity)";
        if (mysqli_query($conn, $insert_sql)) {
            echo "<div class='success'>Product added to cart!</div>";
        } else {
            echo "<div class='error'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="cus_das.css">
    <style>
         body{
            background-image:url("bg.jpg");
            background-size:cover;
            background-position:center;
        }
        .flex {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            
            padding-left:50px;
            margin:auto;
        }
        .flex2 {
            border: 1px solid #ddd;
            border-radius: 8px;
            width: 280px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .flex2 img {
            width: 100%;
            height: auto;
            border-radius: 8px;
        }
        .para p {
            margin: 5px 0;
        }
        form {
            margin-top: 10px;
        }
        input[type="number"] {
            width: 50px;
            margin-right: 10px;
        }
        button {
            padding: 5px 10px;
            border: none;
            background-color: #2c5f2d;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        input{
            border-radius:5px;
            border:none;
            line-height:20px;
            width:30px;
        }
    </style>
</head>
<body>
    <div class="flex">
        <?php
        $sql = "SELECT * FROM products";
        $res = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($res)) {
            echo "
            <div class='flex2'>
                <img src='{$row['thumbnail']}' alt='Product Image'>
                <div class='para'>
                    <p>Product: {$row['title']}</p>
                    <p>Price: {$row['price']}</p>
                    <p>Owner Farmer ID: {$row['farmerid']}</p>
                </div>
                <form action='customer_dash.php' method='POST'>
                    <input type='hidden' name='product_id' value='{$row['id']}'>
                    <input type='number' name='quantity' min='1' max='100' placeholder='Qty' required>
                    <button type='submit' name='add'>Add to Cart</button>
                </form>
            </div>
            ";
        }
        ?>
    </div>
</body>
</html>
