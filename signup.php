


<?php
function showError($message) {
    echo "<div class='alert alert-danger text-center'>$message</div>";
}

function validateUserId($conn, $id) {
    $sql = "SELECT * FROM user WHERE userid='$id'";
    $res = mysqli_query($conn, $sql);
    return mysqli_num_rows($res) > 0;
}

function insertUser($conn, $id, $password, $role) {
    $sql = "INSERT INTO user(userid, password, role) VALUES ('$id', '$password', '$role')";
    return mysqli_query($conn, $sql);
}

function insertFarmer($conn, $name, $id, $phone, $email, $address) {
    $sql = "INSERT INTO farmers(fname, fid, pno, email, addr) VALUES ('$name', '$id', '$phone', '$email', '$address')";
    return mysqli_query($conn, $sql);
}

function insertCustomer($conn, $name, $id, $phone, $email, $address) {
    $sql = "INSERT INTO customer(cname, cid, pno, email, address) VALUES ('$name', '$id', '$phone', '$email', '$address')";
    return mysqli_query($conn, $sql);
}

$toshow = true;
include 'nav_sign.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $error = false;
    require 'connection.php';

    $id = $_POST['id'];
    $phone = $_POST['p'];
    $email = $_POST['em'];
    $password = $_POST['pass'];
    $role = $_POST['ro'];
    $address = $_POST['add'];
    $confirmPassword = $_POST['cpass'];
    $name = $_POST['name'];

    if (validateUserId($conn, $id)) {
        $error = "Enter a unique userid";
    } else {
        if ($password == $confirmPassword) {
            if (insertUser($conn, $id, $password, $role)) {
                if ($role == "Farmer") {
                    if (insertFarmer($conn, $name, $id, $phone, $email, $address)) {
                        header('location:login.php');
                    }
                } else {
                    if (insertCustomer($conn, $name, $id, $phone, $email, $address)) {
                        header('location:login.php');
                    }
                }
            }
        } else {
            $error = "Passwords didn't match";
        }
    }

} else {
    $toshow = false;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Signup Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            background-image: url("bg.jpg");
           background-size: cover;
        }
        .container {
            max-width: 600px;
            margin-top: 50px;
        }
        .form-container {
            background-color: khaki;
            opacity: 0.8;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }
        h1 {
            margin-bottom: 30px;
            color: #007bff;
        }
        .form-label {
            font-weight: bold;
        }
        .btn-primary {
            width: 100%;
        }
        .alert-danger {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="form-container">
            <h1 class="text-center">SIGNUP FORM</h1>

            <form action="signup.php" method="POST">
                <div class="mb-3">
                    <label for="id" class="form-label">UserId</label>
                    <input type="text" class="form-control" id="id" name='id' required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name='p' required>
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name='add' required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name='em' required>
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">UserName</label>
                    <input type="text" class="form-control" id="name" name='name' required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Select Role:</label>
                    <select name='ro' class="form-select" required>
                        <option value="Farmer">Farmer</option>
                        <option value="Customer">Customer</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name='pass' required>
                </div>

                <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" id="confirmPassword" name='cpass' required>
                </div>

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>

            <?php
            if ($toshow && $error) {
                showError($error);
            }
            ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>

