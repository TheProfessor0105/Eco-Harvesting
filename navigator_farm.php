<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navigation Bar</title>
  <style>
    /* General Styles */
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    /* Navigation Bar Styles */
    .navbar {
      display: flex;
      justify-content:space-around;
      align-items: center;
      gap:10px;
      background-color: #2c5f2d;
      padding: 5px 20px;
      color: white;
    }

    .navbar a {
      color: white;
      text-decoration: none;
      padding: 10px 15px;
      transition: background-color 0.3s ease;
    }

    .navbar a:hover {
      background-color: blue;
      border-radius: 5px;
    }

    .navbar .logo {
      font-size: 24px;
      font-weight: bold;
      color:white;
    }

    .navbar .menu {
      display: flex;
      gap: 10px;
      font-size:13px;
    }

    .navbar .menu a {
      text-transform: uppercase;
    }

    /* Mobile Styles */
    @media (max-width: 768px) {
      .navbar .menu {
        flex-direction: column;
        gap: 5px;
      }
    }
  </style>
</head>
<body>
  <div class="navbar">
    <!-- Logo -->
    <a class="logo" href="index.html">EcoHarvest</a>    <!-- Navigation Menu -->
    <div class="menu">
      <a href="farmer_dash.php">Products Added</a>
      <a href="farmers_order.php">Orders</a>
      <a href="add_product.php">Add Product</a>
      <a href="delete_product.php">Delete Product</a>
      <!-- <a href="login.php">Log In</a> -->
      <a href="logout.php">Log Out</a>
      <a href="signup.php">Sign Up</a>
    </div>
  </div>
</body>
</html>
