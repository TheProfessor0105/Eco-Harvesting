<?php
include 'navigator_farm.php';
require 'connection.php';
$_print=false;
// include 'navigator_farm.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    session_start();
    $title = $_POST['title'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    // $farmerid = $_POST['farmerid'];
    $image_link = $_POST['image_link'];
    $sql1="SELECT title from products where title='$title'";
    $res=mysqli_query($conn,$sql1);
    if(mysqli_num_rows($res)>0)
    {
        $_print="<p class='red'>YOU CAN INCREASE THE QUANTITY OF PRODUCT AS PRODUCT ALREADY ADDED</p>";
    }
    // Insert query
    else
    {
    $sql = "INSERT INTO products (title, quantity, price, farmerid, thumbnail) 
            VALUES ('$title', $quantity, $price, {$_SESSION['id']}, '$image_link')";

    if ($conn->query($sql) === TRUE) {
        $_print="<div class='success'>Product inserted successfully!</div>";
    } else {
        echo "<div class='error'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Product</title>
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
            background-color: #f9f9f9;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .red
        {
            color:red;
            font-size:16px;
        }
        .form-container {
            background: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            width: 500px;
            margin:auto;
            margin-top:100px;
        }
        .form-container h2 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            color: #555;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #007bff;
        }
        .form-group button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #0056b3;
        }
        .success {
            color: green;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
        }
        .error {
            color: red;
            font-size: 14px;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Insert Product</h2>
        <form action="add_product.php" method="POST" >
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" id="quantity" name="quantity" required>
            </div>
            <div class="form-group">
                <label for="price">Price:</label>
                <input type="text" id="price" name="price" required>
            </div>
            <!-- <div class="form-group">
                <label for="farmerid">Farmer ID:</label>
                <input type="number" id="farmerid" name="farmerid" required>
            </div> -->
            <div class="form-group">
                <label for="image_link">Image Link:</label>
                <input type="url" id="image_link" name="image_link">
            </div>
            <div class="form-group">
                <button type="submit">Insert Product</button>
            </div>
        </form>
        <?php
        echo "$_print";
        ?>
    </div>
</body>
</html>
