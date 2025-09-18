<?php
include 'navigator_farm.php';
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="cus_das.css">
    <style>
        body{
            background-image:url("bg.jpg");
            background-size:cover;
            background-position:center;
        }
        </style>
</head>
<body>
    <div class="flex">
    <?php
    session_start();
    $sql="SELECT * FROM products WHERE farmerid={$_SESSION['id']}";
    $res=mysqli_query($conn,$sql);
    while($row=mysqli_fetch_assoc($res))
    {
        echo "
        <div class='flex2'>
            <img src='{$row['thumbnail']}'>
            <div class='para'>
            <p>Product: {$row['title']}</p>
            <p>Price: {$row['price']}</p>
            </div>
        </div>
        ";
    }
    ?>
    </div>
</body>
</html>