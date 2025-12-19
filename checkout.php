<?php 
session_start();

require_once("createdb.php");
require_once("component.php");

$db = new createdb("Productdb", "Productttb");
?>

<!doctype html>
<html class="no-js" lang="en">


<!-- Mirrored from htmldemo.net/flosun/flosun/checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:26 GMT -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>FloSun - Flower Shop HTML5 Template</title>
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
    <!-- Checkout Area Start Here -->
    <div class="checkout-area mt-no-text">
        <div class="container custom-container">
            <div class="row">
                <div class="col-12 col-custom">
                    <div class="your-order">
                        <h3 style="text-align:center">Your order</h3>
                        <?php
                            // Kiểm tra xem session có thông tin người dùng không
                            if(isset($_SESSION['username'])) {
                                // Lấy username từ session
                                $username = $_SESSION['username'];

                                // Kết nối đến cơ sở dữ liệu
                                $con = mysqli_connect('localhost', 'root', '', 'Productdb');

                                // Kiểm tra kết nối
                                if(!$con) {
                                    die("Connection failed:".mysqli_connect_error());
                                }

                                // Truy vấn user_id dựa trên username
                                $query_user_id = "SELECT id FROM tbl_user WHERE username = '$username'";
                                $result_user_id = mysqli_query($con, $query_user_id);

                                // Kiểm tra xem user_id có được tìm thấy không
                                if ($result_user_id && mysqli_num_rows($result_user_id) > 0) {
                                    $row = mysqli_fetch_assoc($result_user_id);
                                    $user_id = $row['id'];

                                    // Truy vấn thông tin đơn hàng dựa trên user_id
                                    $query_order = "SELECT * FROM tbl_order WHERE user_id = $user_id";
                                    $result_order = mysqli_query($con, $query_order);

                                    // Kiểm tra xem thông tin đơn hàng có được tìm thấy không
                                    if ($result_order && mysqli_num_rows($result_order) > 0) {
                                        $order_info = mysqli_fetch_assoc($result_order);
                                    ?>                                        
                                        <style>
                                            /* CSS cho căn giữa văn bản */
                                            .order-code {
                                                text-align: center; /* Căn giữa văn bản */
                                            }
                                        </style>

                                        <!-- Hiển thị order_code -->
                                        <p class="order-code">Code Orders: <?= $order_info['order_code'] ?></p>
                                        <!-- Hiển thị order_date -->
                                        <p class="order-code">Time: <?= $order_info['order_date'] ?></p>
                                    <?php    
                                    } else {
                                        echo "<p>No order found for this user.</p>";
                                    }
                                } else {
                                    echo "<p>User not found.</p>";
                                }
                            } else {
                                echo "<p>User not logged in.</p>";
                            }
                        ?>
                        <div class="your-order-table table-responsive">
                            <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="cart-product-name" style="text-align:center;">Information</th>
                                            <th class="cart-product-total" style="text-align:center;">Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td style="padding-left: 10%;">
                                            <address>
                                                <?php
                                                // Thực hiện kết nối đến cơ sở dữ liệu
                                                $con = mysqli_connect($db->servername, $db->username, $db->password, $db->dbname);

                                                // Kiểm tra kết nối
                                                if(!$con) {
                                                    die("Connection failed:".mysqli_connect_error());
                                                }

                                                // Kiểm tra xem session có thông tin người dùng không
                                                if(isset($_SESSION['username'])) {
                                                    // Lấy username từ session
                                                    $username = $_SESSION['username'];

                                                    // Truy vấn user_id dựa trên username
                                                    $query_user_id = "SELECT id FROM tbl_user WHERE username = '$username'";
                                                    $result_user_id = mysqli_query($con, $query_user_id);

                                                    // Kiểm tra xem user_id có được tìm thấy không
                                                    if ($result_user_id && mysqli_num_rows($result_user_id) > 0) {
                                                        $row = mysqli_fetch_assoc($result_user_id);
                                                        $user_id = $row['id'];

                                                        // Truy vấn thông tin đơn hàng dựa trên user_id
                                                        $query_order = "SELECT * FROM tbl_order WHERE user_id = $user_id";
                                                        $result_order = mysqli_query($con, $query_order);

                                                        // Kiểm tra xem thông tin đơn hàng có được tìm thấy không
                                                        if ($result_order && mysqli_num_rows($result_order) > 0) {
                                                            $order_info = mysqli_fetch_assoc($result_order);

                                                            // Hiển thị thông tin thanh toán
                                                            echo "<p><strong>" . $_SESSION['name'] . "</strong></P>";
                                                            echo "<p>Username: " . $_SESSION['username'] . "</P>";
                                                            echo "<p>Phone: " . $_SESSION['phone'] . "</p>";
                                                            echo "<p>Email: " . $_SESSION['email'] . "</p>";
                                                            echo "<p>Payment: ";
                                                            if ($order_info['payment_method'] == 0) {
                                                                echo "Cash Payment";
                                                            } elseif ($order_info['payment_method'] == 1) {
                                                                echo "Bank Payment";
                                                            }
                                                            echo "</p>";
                                                        } else {
                                                            echo "<p>No order found for this user.</p>";
                                                        }
                                                    } else {
                                                        echo "<p>User not found.</p>";
                                                    }
                                                } else {
                                                    echo "<p>User not logged in.</p>";
                                                }
                                                ?>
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
                                            </td>
                                            <td style="padding-left: 10%;">
                                                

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
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>

                                    </tfoot>
                            </table>   
                            <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="cart-product-name">Product</th>
                                            <th class="cart-product-total">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Kiểm tra xem người dùng đã đăng nhập chưa
                                        if (isset($_SESSION['username'])) {
                                            // Lấy username từ session
                                            $username = $_SESSION['username'];

                                            // Kết nối đến cơ sở dữ liệu
                                            $con = mysqli_connect('localhost', 'root', '', 'Productdb');

                                            // Kiểm tra kết nối
                                            if (!$con) {
                                                die("Connection failed:" . mysqli_connect_error());
                                            }

                                            // Truy vấn user_id dựa trên username
                                            $query_user_id = "SELECT id FROM tbl_user WHERE username = '$username'";
                                            $result_user_id = mysqli_query($con, $query_user_id);

                                            // Kiểm tra xem user_id có được tìm thấy không
                                            if ($result_user_id && mysqli_num_rows($result_user_id) > 0) {
                                                $row = mysqli_fetch_assoc($result_user_id);
                                                $user_id = $row['id'];

                                                // Truy vấn thông tin đơn hàng mới nhất của người dùng
                                                $query_latest_order = "SELECT * FROM tbl_order WHERE user_id = $user_id ORDER BY order_date DESC LIMIT 1";
                                                $result_latest_order = mysqli_query($con, $query_latest_order);

                                                // Kiểm tra xem có đơn hàng mới nhất không
                                                if ($result_latest_order && mysqli_num_rows($result_latest_order) > 0) {
                                                    $order_info = mysqli_fetch_assoc($result_latest_order);
                                                    // Lấy id của đơn hàng mới nhất
                                                    $order_id = $order_info['id'];

                                                    // Truy vấn thông tin chi tiết sản phẩm dựa trên id của đơn hàng mới nhất
                                                    $query_order_detail = "SELECT * FROM tbl_order_detail WHERE order_id = $order_id";
                                                    $result_order_detail = mysqli_query($con, $query_order_detail);

                                                    // Kiểm tra xem có thông tin chi tiết sản phẩm không
                                                    if ($result_order_detail && mysqli_num_rows($result_order_detail) > 0) {
                                                        while ($order_detail = mysqli_fetch_assoc($result_order_detail)) {
                                                            // Lấy thông tin sản phẩm từ bảng productttb dựa trên product_id
                                                            $product_id = $order_detail['product_id'];
                                                            $query_product = "SELECT * FROM productttb WHERE prd_id = $product_id";
                                                            $result_product = mysqli_query($con, $query_product);
                                                            $product_info = mysqli_fetch_assoc($result_product);

                                                            // Hiển thị thông tin sản phẩm
                                                            ?>
                                                            <tr class="cart_item">
                                                                <td class="cart-product-name" style="padding-left: 10%;">
                                                                    <img class="img-fluid" src="<?= $product_info['image'] ?>" alt="<?= $product_info['prd_name'] ?>" style="width: 50px; height: 50px; float: left; margin-right: 10px;"/>
                                                                    <div style="overflow: hidden;"> <!-- Đảm bảo tên sản phẩm không bị tràn ra khỏi hàng -->
                                                                        <?= $product_info['prd_name'] ?><strong class="product-quantity"> × <?= $order_detail['quantity'] ?></strong>
                                                                    </div>
                                                                </td>
                                                                <td class="cart-product-total text-center">
                                                                    <span class="amount"><?= number_format($order_detail['total_price'], 0, ",", ".") ?> đ</span>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='2'>No products found for this order.</td></tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='2'>No orders found for this user.</td></tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='2'>User not found.</td></tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='2'>User not logged in.</td></tr>";
                                        }
                                        ?>
                                    </tbody>

                                    <tfoot>
                                    <?php
                                        // Khởi tạo biến tổng số lượng sản phẩm và tổng giá
                                        $total_items = 0;
                                        $subtotal = 0;
                                    
                                        // Duyệt qua từng sản phẩm trong tbody
                                        foreach ($result_order_detail as $order_detail) {
                                            // Cập nhật tổng số lượng sản phẩm và tổng giá
                                            $total_items += $order_detail['quantity'];
                                            $subtotal += $order_detail['total_price'];
                                        }
                                    
                                        // In ra tổng số lượng sản phẩm và tổng tiền
                                        echo "<tr class='cart-subtotal'>";
                                        echo "<th style='padding-left: 10%;'>Cart Subtotal <h6>($total_items items)</h6></th>";
                                        echo "<td class='text-center'><span class='amount'>" . number_format($subtotal, 0, ",", ".") . " đ</span></td>";
                                        echo "</tr>";
                                    
                                        echo "<tr class='order-total'>";
                                        echo "<th style='padding-left: 10%;'>Order Total</th>";
                                        echo "<td class='text-center'><strong><span class='amount'>" . number_format($subtotal, 0, ",", ".") . " đ</span></strong></td>";
                                        echo "</tr>";
                                        ?>

                                    </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Checkout Area End Here -->
    <!--Footer Area Start-->
    <footer class="footer-area mt-text-3">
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

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>


</body>


<!-- Mirrored from htmldemo.net/flosun/flosun/checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:27 GMT -->
</html>