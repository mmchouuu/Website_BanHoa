<?php 
    session_start();

    require_once("createdb.php");
    require_once("component.php");

    $db = new createdb("Productdb", "Productttb");
    
?>

<!doctype html>
<html class="no-js" lang="en">


<!-- Mirrored from htmldemo.net/flosun/flosun/cart.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:26 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>FloSun - Flower Shop</title>
    <meta name="robots" content="noindex, follow" />
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.ico">

    <!-- CSS
	============================================ -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="assets/css/vendor/font.awesome.min.css">
    <!-- Linear Icons CSS -->
    <link rel="stylesheet" href="assets/css/vendor/linearicons.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="assets/css/plugins/swiper-bundle.min.css">
    <!-- Animation CSS -->
    <link rel="stylesheet" href="assets/css/plugins/animate.min.css">
    <!-- Jquery ui CSS -->
    <link rel="stylesheet" href="assets/css/plugins/jquery-ui.min.css">
    <!-- Nice Select CSS -->
    <link rel="stylesheet" href="assets/css/plugins/nice-select.min.css">
    <!-- Magnific Popup -->
    <link rel="stylesheet" href="assets/css/plugins/magnific-popup.css">

    <!-- Main Style CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

 

    <!-- Header Area Start Here -->
    <?php
        require_once("header-login.php");

    ?>
    <!-- Header Area End Here -->
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3">Order</h3>
                        <ul>
                            <li><a href="index-3.php">Home</a></li>
                            <li>Order</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- cart main wrapper start -->
    <div class="cart-main-wrapper mt-no-text">
            <div class="container custom-area">
                <form action="cart.php?action=submit" method="POST">
                    <div class="row">
                    <div class="col-lg-6 col-12 col-custom">
                            <div class="checkbox-form">
                                <h3>Your Informations</h3>
                                <address>
                                    <p><strong><?php echo $_SESSION['name']; ?></strong></P>
                                    <p>Username: <?php echo $_SESSION['username']; ?></P>
                                    <p>Phone: <?php echo $_SESSION['phone'];?></p>
                                    <p>Email: <?php echo $_SESSION['email'];?></p>
                                </address>
                                
                                <?php
                                    $con = mysqli_connect($db->servername, $db->username, $db->password, $db->dbname);

                                    if(!$con) {
                                        die("Connection failed:".mysqli_connect_error());
                                    }
                                
                                    if(!isset($_SESSION['cart'])) {
                                        $_SESSION['cart'] = array();
                                    }
                                    // Check if the username is set in the session
                                    if(isset($_SESSION['username'])) {
                                        // Fetch username from session
                                        $username = $_SESSION['username'];

                                        // Fetch user_id based on username
                                        $query_user_id = "SELECT id FROM tbl_user WHERE username = '$username'";
                                        $result_user_id = mysqli_query($con, $query_user_id);

                                        // Check if user_id is found
                                        if ($result_user_id && mysqli_num_rows($result_user_id) > 0) {
                                            $row = mysqli_fetch_assoc($result_user_id);
                                            $user_id = $row['id'];

                                            // Fetch address info based on user_id
                                            $query_address = "SELECT * FROM tbl_address WHERE user_id = $user_id";
                                            $result_address = mysqli_query($con, $query_address);

                                            // Check if address info is found
                                            if ($result_address && mysqli_num_rows($result_address) > 0) {
                                                $address_info = mysqli_fetch_assoc($result_address);
                                            } else {
                                                echo "<p>No address found for this user.</p>";
                                                // You might want to handle this case appropriately
                                            }
                                        } else {
                                            echo "<p>User not found.</p>";
                                            // You might want to handle this case appropriately
                                        }
                                    } else {
                                        echo "<p>User not logged in.</p>";
                                        // You might want to handle this case appropriately
                                    }
                                ?>

                                <!-- Display address information -->
                                <div class="address-info">
                                    <?php if(isset($address_info)) : ?>
                                        <p>Address: <?php echo $address_info['address']; ?></p>
                                        <p>Street: <?php echo $address_info['street']; ?></p>
                                        <p>Ward: <?php echo $address_info['ward']; ?></p>
                                        <p>District: <?php echo $address_info['district']; ?></p>
                                        <p>Full Address: <?php echo $address_info['full_address']; ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php
                                // Check if the username is set in the session
                                if(isset($_SESSION['username'])) {
                                    // Fetch username from session
                                    $username = $_SESSION['username'];

                                    // Fetch user_id based on username
                                    $query_user_id = "SELECT id FROM tbl_user WHERE username = '$username'";
                                    $result_user_id = mysqli_query($con, $query_user_id);

                                    // Check if user_id is found
                                    if ($result_user_id && mysqli_num_rows($result_user_id) > 0) {
                                        $row = mysqli_fetch_assoc($result_user_id);
                                        $user_id = $row['id'];

                                        // Insert new address into tbl_address
                                        if(isset($_POST['ship-box'])) {
                                            $address = isset($_POST['address']) ? $_POST['address'] : '';
                                            $street = isset($_POST['street']) ? $_POST['street'] : '';
                                            $ward = isset($_POST['ward']) ? $_POST['ward'] : '';
                                            $district = isset($_POST['district']) ? $_POST['district'] : '';
                                            $full_address = "$address, $street, $ward, $district";

                                            $query_insert_address = "INSERT INTO tbl_address (user_id, address, street, ward, district, full_address) VALUES ($user_id, '$address', '$street', '$ward', '$district', '$full_address')";
                                            $result_insert_address = mysqli_query($con, $query_insert_address);

                                            if (!$result_insert_address) {
                                                echo "Failed to insert new address.";
                                                exit;
                                            }

                                            // Get the inserted address_id
                                            $address_id = mysqli_insert_id($con);
                                        }
                                        else {
                                            // Fetch address_id based on user_id
                                            $query_address_id = "SELECT address_id FROM tbl_address WHERE user_id = $user_id";
                                            $result_address_id = mysqli_query($con, $query_address_id);

                                            if ($result_address_id && mysqli_num_rows($result_address_id) > 0) {
                                                $row = mysqli_fetch_assoc($result_address_id);
                                                $address_id = $row['address_id'];
                                            }
                                            else {
                                                // Handle case where no address is found
                                                echo "No address found for this user.";
                                                // You may choose to handle this differently based on your application's logic
                                            }
                                        }
                                    }
                                    else {
                                        echo "<p>User not found.</p>";
                                        // You might want to handle this case appropriately
                                    }
                                }
                                else {
                                    echo "<p>User not logged in.</p>";
                                    // You might want to handle this case appropriately
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 col-custom your-order">
                        <!-- Cart Calculation Area -->
                        <div class="cart-calculator-wrapper">
                            <div class="cart-calculate-items">
                                <h3>Cart Totals</h3>
                                <div class="table-responsive">
                                    <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="cart-product-name">Image</th>
                                            <th class="cart-product-name">Product</th>
                                            <th class="cart-product-name">Quantiy</th>
                                            <th class="cart-product-total">Total</th>
                                        </tr>
                                    </thead>
                                    <tr>
                                                    <input type="hidden" name="product_id" value="<?= $row['prd_id']?>">
                                                    <td name="product_img" class="pro-thumbnail"><a href="#"><img class="img-fluid" src="<?= $row['image']?>" alt="Product" /></a></td>
                                                    <td name="product_name" class="pro-title"><a href="#"><?= $row['prd_name']?></a></td>
                                                    <td class="pro-quantity">
                                                        <div class="quantity">
                                                            <div class="cart-plus-minus">
                                                                <input name="quantity[<?= $row['prd_id']?>]" class="cart-plus-minus-box" value="<?= $_SESSION['cart'][$row['prd_id']]?>" type="text"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="pro-subtotal"><span><?= number_format($row['price'] * $_SESSION["cart"][$row['prd_id']] , 0,",",".") ?>đ</span></td>
                                    </tr>
                                    <td>Sub Total
                                        <h6>(<?= $total_items ?> items)</h6>
                                    </td>
                                    <td>
                                    <?php
                                        // Calculate subtotal
                                        $subtotal = 0;
                                        foreach ($_SESSION['cart'] as $product_id => $quantity) {
                                            // Fetch product price from database
                                            $query_price = "SELECT price FROM productttb WHERE prd_id = $product_id";
                                            $result_price = mysqli_query($con, $query_price);
                                            if ($result_price && mysqli_num_rows($result_price) > 0) {
                                                $row = mysqli_fetch_assoc($result_price);
                                                $price = $row['price'];
                                                // If quantity is 0, set the price for this item to 0
                                                $subtotal += ($quantity == 0) ? 0 : ($price * $quantity);
                                            }
                                        }
                                        echo number_format($subtotal, 0,",",".") . " VND"; 
                                    ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Shipping</td>
                                    <td>FREE</td>
                                </tr>
                                <tr class="total">
                                    <td>Total</td>
                                    <td class="total-amount">
                                        <?php echo number_format($subtotal, 0,",",".") . " VND"; ?>
                                    </td>
                                </tr>

                                    </table>
                                </div>
                            </div>
                            <div class="payment-method">
                                <div class="payment-accordion">
                                <div id="accordion">
                                    <div class="card">
                                        <div class="card-header" id="payment-1">
                                            <h5 class="panel-title mb-3">
                                                <input id="cashPayment" type="radio" name="paymentType" value="0">
                                                <label for="cashPayment">Cash Payment</label>
                                            </h5>
                                        </div>
                                        <div class="coupon-accordion card card-header">
                                            <div class="card-header" id="payment-2">
                                                <h5 class="panel-title mb-3">
                                                    <input id="showlogin" type="radio" name="paymentType" value="1">
                                                    <label for="bankPayment">Bank Payment</label>
                                                </h5>
                                                <div id="checkout-login" class="coupon-content">
                                                    <div class="coupon-info">
                                                    <div class="coupon-info">
                                                        <p class="form-row-first">
                                                            <label>Bank <span class="required">*</span></label>
                                                            <input type="text" name="bank_name" value="<?= isset($_SESSION['bank_name']) ? $_SESSION['bank_name'] : ''; ?>"> <!-- Thêm kiểm tra isset() -->
                                                        </p>
                                                        <p class="form-row-last">
                                                            <label>Number Bank <span class="required">*</span></label>
                                                            <input type="number" name="account_number" value="<?= isset($_SESSION['account_number']) ? $_SESSION['account_number'] : ''; ?>"> <!-- Thêm kiểm tra isset() -->
                                                        </p>
                                                    </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                </div>
                            </div>
                            <input type="submit" name="order-click" id="placeOrderButton" href="checkout.php" class="btn flosun-button primary-btn rounded-0 black-btn w-100" value="Proceed To Checkout">
                        </div>
                    </div>
                    </div>
                </form>
            </div>
    </div>
    <!-- cart main wrapper end -->
    <!--Footer Area Start-->
    <footer class="footer-area mt-no-text">
        <div class="footer-widget-area">
            <div class="container container-default custom-area">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-3 col-custom">
                        <div class="single-footer-widget m-0">
                            <div class="footer-logo">
                                <a href="index.html">
                                    <img src="assets/images/logo/logo-footer.png" alt="Logo Image">
                                </a>
                            </div>
                            <p class="desc-content">Lorem Khaled Ipsum is a major key to success. To be successful you’ve got to work hard you’ve got to make it.</p>
                            <div class="social-links">
                                <ul class="d-flex">
                                    <li>
                                        <a class="rounded-circle" href="#" title="Facebook">
                                            <i class="fa fa-facebook-f"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="rounded-circle" href="#" title="Twitter">
                                            <i class="fa fa-twitter"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="rounded-circle" href="#" title="Linkedin">
                                            <i class="fa fa-linkedin"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="rounded-circle" href="#" title="Youtube">
                                            <i class="fa fa-youtube"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="rounded-circle" href="#" title="Vimeo">
                                            <i class="fa fa-vimeo"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-2 col-custom">
                        <div class="single-footer-widget">
                            <h2 class="widget-title">Information</h2>
                            <ul class="widget-list">
                                <li><a href="about-us.html">Our Company</a></li>
                                <li><a href="contact-us.html">Contact Us</a></li>
                                <li><a href="about-us.html">Our Services</a></li>
                                <li><a href="about-us.html">Why We?</a></li>
                                <li><a href="about-us.html">Careers</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-2 col-custom">
                        <div class="single-footer-widget">
                            <h2 class="widget-title">Quicklink</h2>
                            <ul class="widget-list">
                                <li><a href="about-us.html">About</a></li>
                                <li><a href="blog.html">Blog</a></li>
                                <li><a href="shop.html">Shop</a></li>
                                <li><a href="cart.html">Cart</a></li>
                                <li><a href="contact-us.html">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-2 col-custom">
                        <div class="single-footer-widget">
                            <h2 class="widget-title">Support</h2>
                            <ul class="widget-list">
                                <li><a href="contact-us.html">Online Support</a></li>
                                <li><a href="contact-us.html">Shipping Policy</a></li>
                                <li><a href="contact-us.html">Return Policy</a></li>
                                <li><a href="contact-us.html">Privacy Policy</a></li>
                                <li><a href="contact-us.html">Terms of Service</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6 col-lg-3 col-custom">
                        <div class="single-footer-widget">
                            <h2 class="widget-title">See Information</h2>
                            <div class="widget-body">
                                <address>123, ABC, Road ##, Main City, Your address goes here.<br>Phone: 01234 567 890<br>Email: https://example.com</address>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-copyright-area">
            <div class="container custom-area">
                <div class="row">
                    <div class="col-12 text-center col-custom">
                        <div class="copyright-content">
                            <p>Copyright © 2021 <a href="https://hasthemes.com/" title="https://hasthemes.com/">HasThemes</a> | Built with&nbsp;<strong>FloSun</strong>&nbsp;by <a href="https://hasthemes.com/" title="https://hasthemes.com/">HasThemes</a>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!--Footer Area End-->

    <!-- JS
============================================ -->


    <!-- jQuery JS -->
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <!-- jQuery Migrate JS -->
    <script src="assets/js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <!-- Modernizer JS -->
    <script src="assets/js/vendor/modernizr-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>


    <!-- Swiper Slider JS -->
    <script src="assets/js/plugins/swiper-bundle.min.js"></script>
    <!-- nice select JS -->
    <script src="assets/js/plugins/nice-select.min.js"></script>
    <!-- Ajaxchimpt js -->
    <script src="assets/js/plugins/jquery.ajaxchimp.min.js"></script>
    <!-- Jquery Ui js -->
    <script src="assets/js/plugins/jquery-ui.min.js"></script>
    <!-- Jquery Countdown js -->
    <script src="assets/js/plugins/jquery.countdown.min.js"></script>
    <!-- jquery magnific popup js -->
    <script src="assets/js/plugins/jquery.magnific-popup.min.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


    <!-- Main JS -->
    <script src="assets/js/main.js"></script>


</body>


<!-- Mirrored from htmldemo.net/flosun/flosun/cart.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:26 GMT -->
</html>
