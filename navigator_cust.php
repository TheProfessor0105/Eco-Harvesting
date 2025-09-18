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
      justify-content: space-between;
      align-items: center;
      background-color: #2c5f2d;
      padding: 10px 20px;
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
    <a class="logo" href="index.html">EcoHarvest</a>
    <!-- Navigation Menu -->
    <div class="menu">
      <a href="customer_dash.php">Products</a>
      <a href="display_cart.php">Cart</a>
      <a href="display_orders.php">Orders</a>
      <!-- <a href="login.php">Log In</a> -->
      <a href="logout.php">Log Out</a>
      <a href="signup.php">Sign Up</a>
    </div>
  </div>
</body>
</html>
