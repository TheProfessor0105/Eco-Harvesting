<?php
$toshow = false;
include 'navigator_log.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $error = false;
    require 'connection.php';
    $id = $_POST['id'];
    $password = $_POST['pass'];
    $sql = "SELECT * FROM user where userid='$id' AND password='$password'";
    $sql1 = "SELECT role FROM user where userid='$id' AND password='$password'";
    $res = mysqli_query($conn, $sql);
    $res2 = mysqli_query($conn, $sql1);
    $row = mysqli_fetch_assoc($res2);
    $num = mysqli_num_rows($res);
    if ($num > 0) {
        session_start();
        $_SESSION['login'] = true;
        $_SESSION['id'] = $id;
        $_SESSION['role'] = $row['role'];
        if ($row['role'] == 'Farmer') {
            header("Location:farmer_dash.php");
        } else if($row['role'] == 'Customer'){
            header("Location:customer_dash.php");
        }
        else
        {
          header("location:admin.php");
        }
    } else {
        $toshow = true;
        $error = "WRONG CREDENTIALS";
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f6fff0;
            color: #2c5f2d;
            font-family: Arial, sans-serif;
            background-image: url("./bg.jpg");
            background-size: cover;
        }

        .container {
            max-width: 500px;
            margin-top: 80px;
        }

        .form-container {
            background-color: khaki;
            opacity: 0.7;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #007bff;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-label {
            font-weight: bold;
        }

        .alert-danger {
            margin-top: 20px;
        }

        .btn-primary {
            width: 100%;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="form-container">
            <h1>LOGIN FORM</h1>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">User Id</label>
                    <input type="text" class="form-control" id="exampleInputEmail1" name="id" required>
                    <div id="emailHelp" class="form-text">Enter your registered UserId.</div>
                </div>

                <div class="mb-3">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" class="form-control" id="exampleInputPassword1" name="pass" required>
                </div>

                <button type="submit" class="btn btn-primary">Login</button>
            </form>

            <?php
            if ($toshow) {
                echo "<div class='alert alert-danger text-center mt-3'>$error</div>";
            }
            ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>

</html>
