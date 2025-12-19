<?php
session_start();
include "connect.php";
include "signupad.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adding Users</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container-fluid {
            padding: 20px;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #34425A;
            color: #fff;
            border-radius: 10px 10px 0 0;
        }
        .card-body {
            padding: 20px;

        }
        label {
            font-weight: bold;
        }
        input[type="file"] {
            margin-top: 5px;
        }
        button[type="submit"] {
            margin-top: 20px;
        }
        .custom-button {
    background-color: #34425A;
    color: #fff;
}
.form-group {
    width:50px;
}
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h2>Adding Users</h2>
        </div>
        <div class="card-body">
        <form  action="<?php echo $_SERVER['PHP_SELF'];?>" method="post" class="form" id="form-1">
                            <div class="form-group">
                                <label for="fullname" class="form-fullname"></label>
                            <div class="single-input-item mb-3">
                                <input id="fullname" name="name" type="text" placeholder="Fullname">
                            </div>
                            </div>
                            <!-- <div class="single-input-item mb-3">
                                <input type="phone" placeholder="Phone">
                            </div> -->
                            <div class="single-input-item mb-3">
                                <input name="email" type="email" placeholder="Email">
                            </div>
                            <div class="single-input-item mb-3">
                                <input name="username" type="username" placeholder="Username">
                            </div>
                            <div class="single-input-item mb-3">
                                <input name="password" type="password" placeholder="Enter your password">
                            </div>
                            <div class="single-input-item mb-3">
                                <input name="conpassword" type="conpassword" placeholder="Conform your password">
                            </div>
                            <div class="single-input-item mb-3">
    <button name="dangki" class="btn flosun-button secondary-btn theme-color rounded-0 custom-button">Add</button>
</div>

                            <?php
                            if (isset($success)) {
                                    echo '<script>showSuccessMessage();</script>'; // Gọi hàm JavaScript khi đăng ký thành công
                                    }
                            ?>
                        </form></div>
                        <?php if(isset($err)) { echo '<p>' . $err . '</p>'; } ?>
                        <?php if(isset($sucess)) { echo '<p>' . $sucess . '</p>'; } ?>
        </div>
    </div>
</div>

</body>
</html>
