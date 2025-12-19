<?php
// session_start();
include "connect.php";
include "logout.php";

if (isset($_POST['save'])) {
    $username = $_POST['username'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $birthday = $_POST['birthday'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $ward = $_POST['ward'];
    $street = $_POST['street'];
    $district = $_POST['district'];

    // Update user information in tbl_user table
    $sql_user = "UPDATE tbl_user 
                 SET name='$name', email='$email', birthday='$birthday', phone='$phone', 
                 address='$address', street='$street', ward='$ward', district='$district',
                 status='Active' 
                 WHERE username='$username'";

    if ($conn->query($sql_user) === TRUE) {
        // Retrieve user_id of the user from tbl_user
        $sql_get_user_id = "SELECT id FROM tbl_user WHERE username = '$username'";
        $result = $conn->query($sql_get_user_id);

        if ($result !== false && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $user_id = $row['id'];

            // Insert or update address information in tbl_address table
            $sql_address = "INSERT INTO tbl_address (user_id, username, address, street, ward, district, full_address) 
                            VALUES ('$user_id', '$username', '$address', '$street', '$ward', '$district', 
                            CONCAT('$address', ', ', '$street', ', ', '$ward', ', ', '$district'))
                            ON DUPLICATE KEY UPDATE 
                            username='$username', address='$address', street='$street', ward='$ward', district='$district', 
                            full_address=CONCAT('$address', ', ', '$street', ', ', '$ward', ', ', '$district')";
            
            if ($conn->query($sql_address) === TRUE) {
                $_SESSION['update_success'] = "Vui lòng đăng nhập lại để xem thông tin được cập nhật.";
            } else {
                $_SESSION['err_success'] = "Lỗi khi cập nhật dữ liệu địa chỉ: " . $conn->error;
            }
        } else {
            $_SESSION['err_success'] = "Không tìm thấy người dùng với tên người dùng '$username'.";
        }
    } else {
        $_SESSION['err_success'] = "Lỗi khi cập nhật dữ liệu: " . $conn->error;
    }
}



?>



<!doctype html>
<html class="no-js" lang="en">


<!-- Mirrored from htmldemo.net/flosun/flosun/my-account.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:27 GMT -->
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
        require_once('header-login.php');
    ?>
    <!-- Header Area End Here -->
    <!-- Breadcrumb Area Start Here -->
    <div class="breadcrumbs-area position-relative">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="breadcrumb-content position-relative section-content">
                        <h3 class="title-3">My Account</h3>
                        <ul>
                            <li><a href="home-login.php">Home</a></li>
                            <li>My Account</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- my account wrapper start -->
    <div class="my-account-wrapper mt-no-text">
        <div class="container container-default-2 custom-area">
            <div class="row">
                <div class="col-lg-12 col-custom">
                    <!-- My Account Page Start -->
                    <div class="myaccount-page-wrapper">
                        <!-- My Account Tab Menu Start -->
                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-custom">
                                <div class="myaccount-tab-menu nav" role="tablist">
                                    <a href="#dashboad" class="active" data-bs-toggle="tab"><i class="fa fa-dashboard"></i>
                                        Dashboard</a>
                                    <a href="#orders" data-bs-toggle="tab"><i class="fa fa-cart-arrow-down"></i> Orders</a>
                                    <!-- <a href="#payment-method" data-bs-toggle="tab"><i class="fa fa-credit-card"></i> Bank Account </a> -->
                                    <a href="#address-edit" data-bs-toggle="tab"><i class="fa fa-map-marker"></i> address</a>
                                    <a href="#account-info" data-bs-toggle="tab"><i class="fa fa-user"></i> Account Details</a>
                                    <?php
                                        echo"
                                        <a href='home.php?logout=true'><i class='fa fa-sign-out'></i> Logout</a>
                                        "
                                        ?>
                                </div>
                            </div>
                            <!-- My Account Tab Menu End -->

                            <!-- My Account Tab Content Start -->
                            <div class="col-lg-9 col-md-8 col-custom">
                                <div class="tab-content" id="myaccountContent">
                                    <!-- Single Tab Content Start -->
                                    <div class="tab-pane fade show active" id="dashboad" role="tabpanel">
                            <div class="myaccount-content">
                                <h3>Dashboard</h3>
                                <div class="welcome">
                                    <?php
                                    // Kiểm tra xem tên người dùng có được đặt trong session không
                                    if (isset($_SESSION['username'])) {
                                        $username = $_SESSION['username'];
                                        echo "<p>Hello, <strong>$username</strong> (If Not <strong>$username</strong> !<a href='logout.php' class=''> Logout</a>)</p>";
                                    } else {
                                        // Nếu không có tên người dùng, sử dụng "guest"
                                        echo "<p>Hello, <strong>$username</strong> (If Not <strong>$username</strong> !<a href='logout.php' class=''> Logout</a>)</p>";
                                    } 
                                    ?>
                                </div>
                                <?php
                                // Kiểm tra xem thông tin người dùng đã được điền chưa
                                $account_completed = isset($_SESSION['name']) && isset($_SESSION['email']) && isset($_SESSION['birthday']) && isset($_SESSION['phone']) && isset($_SESSION['address']) && isset($_SESSION['street']) && isset($_SESSION['ward']) && isset($_SESSION['district']);
                                if ($account_completed) {
                                    echo "<p class='mb-0'>From your account dashboard. You can easily check and view recent orders and manage your shipping addresses.</p>";
                                } else {
                                    echo "<p class='mb-0'>From your account dashboard, now add your information and address for easy delivery.</p>";
                                }
                                ?>
                            </div>
                        </div>

                                    <!-- Single Tab Content End -->

                                    <!-- Single Tab Content Start -->
                                    <div class="tab-pane fade" id="orders" role="tabpanel">
                                        <div class="myaccount-content">
                                            <h3>Orders</h3>
                                            <div class="myaccount-table table-responsive text-center">
                                                <?php
                                                // Kiểm tra nếu người dùng đã đăng nhập
                                                if(isset($_SESSION['username'])) {
                                                    $username = $_SESSION['username'];

                                                    // Truy vấn cơ sở dữ liệu để lấy thông tin đơn hàng của người dùng
                                                    $sql = "SELECT * FROM tbl_order WHERE user_id = (SELECT id FROM tbl_user WHERE username = '$username')";
                                                    $result = $conn->query($sql);

                                                    if ($result->num_rows > 0) {
                                                        // Khởi tạo biến đếm
                                                        $orderCount = 1;

                                                        // In ra thông tin đơn hàng
                                                        echo "<table>";
                                                        echo "<tr><th>STT</th><th>Date</th><th>Status</th><th>Total</th><th>Action</th></tr>";
                                                        while($row = $result->fetch_assoc()) {
                                                            // In ra thông tin đơn hàng và tăng biến đếm sau mỗi lần lặp
                                                            echo "<tr><td>" . $orderCount . "</td><td>" . $row["order_date"]. "</td><td>" . $row["status"]. "</td><td>" .  number_format($row['total'], 0,",",".")."đ". "</td>";
                                                            // Tạo link chuyển hướng đến checkout.php với tham số order_id
                                                            echo "<td><a href='order.php?order_id=" . $row["id"] . "' class='btn flosun-button secondary-btn theme-color rounded-0'>View</a></td></tr>";
                                                            $orderCount++;
                                                        }
                                                        echo "</table>";
                                                    } else {
                                                        echo "No orders found.";
                                                    }
                                                } else {
                                                    echo "Please log in first.";
                                                }
                                                ?>
                                            </div>

                                        </div>
                                    </div>
                                    <!-- $conn = new mysqli('localhost', 'root', '', 'Productdb'); -->
                
                                    <!-- Single Tab Content End -->

                                    <!-- Single Tab Content Start -->
                                    <!-- <div class="tab-pane fade" id="payment-method" role="tabpanel">
                                        <div class="myaccount-content">
                                            <h3>Adding Bank Account</h3>
                                            
                                            <div class="address-form">
                                                <form action="my-account.php" method="post">
                                                <p class="saved-message">Please ensure the accuracy of the information provided</p>
                                                <div class="single-input-item mb-3">
                                                        <label for="bank-name" class="required mb-1">Bank name</label>
                                                        <input name="bank-name" type="bank-name" id="bank-name" placeholder="Bank name"   value="<?php echo $_SESSION[''];?>"/> -->
                                                        <!-- <input name="bank-name" type="bank-name" id="bank-name" placeholder="Ex: BIDV bank" />
                                                    </div>
                                                    <div class="single-input-item mb-3">
                                                        <label for="account number" class="required mb-1">Account number</label>
                                                        <input name="account number" type="account number" id="account number" placeholder="Account number"  />
                                                    </div>
                                                    <a href="#" class="btn flosun-button secondary-btn theme-color  rounded-0"><i class="fa fa-edit mr-2"> </i> Save Changes </a>
                                            <a href="#" class="btn flosun-button secondary-btn theme-color  rounded-0"><i class="fa fa-edit mr-2"></i> Add Bank Account</a>
                                                </form>
                                            </div>
                                        </div>
                                    </div> -->
                                    <!-- Single Tab Content End -->

                                    <!-- Single Tab Content Start -->
                                    <div class="tab-pane fade" id="address-edit" role="tabpanel">
                                        <div class="myaccount-content">
                                            <h3>Billing Address</h3>
                                            <?php
                                            // Retrieve user_id from tbl_user
                                            $sql_get_user_id = "SELECT id FROM tbl_user WHERE username = '$username'";
                                            $result = $conn->query($sql_get_user_id);

                                            if ($result !== false && $result->num_rows > 0) {
                                                $row = $result->fetch_assoc();
                                                $user_id = $row['id'];

                                                // Retrieve address information from tbl_address
                                                $sql_address = "SELECT * FROM tbl_address WHERE user_id = '$user_id'";
                                                $result_address = $conn->query($sql_address);

                                                if ($result_address->num_rows > 0) {
                                                    // Fetch the first row of the result set
                                                    $row_address = $result_address->fetch_assoc();
                                                    
                                                    echo "<div class='address-info'>";
                                                    echo "<p>Address: " . $row_address['address'] . "</p>";
                                                    echo "<p>Street: " . $row_address['street'] . "</p>";
                                                    echo "<p>Ward: " . $row_address['ward'] . "</p>";
                                                    echo "<p>District: " . $row_address['district'] . "</p>";
                                                    echo "<p>Full Address: " . $row_address['full_address'] . "</p>";
                                                    echo "</div>";
                                                } else {
                                                    echo "<p>No address found.</p>";
                                                }
                                            } else {
                                                echo "<p>No address found.</p>";
                                            }
                                            ?>
                                            
                                        
                                        </div>
                                    </div>

                                    <!-- Single Tab Content End -->

                                    <!-- Single Tab Content Start -->
                                    <div class="tab-pane fade" id="account-info" role="tabpanel">
                                        <div class="myaccount-content">
                                            <h3>Account Details</h3>
                                            <div class="account-details-form">
                                                <form  action="my-account.php" method="post" >
                                                    <div class="row">
                                                        <div class="col-lg-6 col-custom">
                                                            <div class="single-input-item mb-3">
                                                                <label for="username" class="required mb-1">Username</label>
                                                                <input type="text" id="username" placeholder="Username" name="username" minlength="5"  value="<?php echo $_SESSION['username'];?>" />
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 col-custom">
                                                            <div class="single-input-item mb-3">
                                                                <label for="fullname" class="required mb-1">Fullname</label>
                                                                <input name="name" type="text" id="fullname" placeholder="Fullname"  value="<?php echo $_SESSION['name'];?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="single-input-item mb-3">
                                                        <label for="email" class="required mb-1">Email</label>
                                                        <input name="email" type="email" id="email" placeholder="Email" pattern=".+@gmail\.com"  value="<?php echo $_SESSION['email'];?>"/>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-6 col-custom">
                                                            <div class="single-input-item mb-3">
                                                                <label for="birthday" class="required mb-1">Birthday</label>
                                                                <input name="birthday" type="date" id="birthday" placeholder=""  value="<?php echo $_SESSION['birthday'];?>" />
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 col-custom">
                                                            <div class="single-input-item mb-3">
                                                                <label for="phone" class="required mb-1">Phone</label>
                                                                <input name="phone" type="tel" id="phone" placeholder="VD: 0374141806" pattern="[0-9]{10}"  value="<?php echo $_SESSION['phone'];?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-6 col-custom">
                                                            <div class="single-input-item mb-3">
                                                                <label for="address" class="required mb-1">Address</label>
                                                                <input name="address" type="text" id="address" placeholder="Address" value="<?php echo $_SESSION['address'];?>" />
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 col-custom">
                                                            <div class="single-input-item mb-3">
                                                                <label for="street" class="required mb-1">Street</label>
                                                                <input name="street" type="text" id="street" placeholder="Street"value="<?php echo $_SESSION['street'];?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-6 col-custom">
                                                            <div class="single-input-item mb-3">
                                                                <label for="ward" class="required mb-1">Ward</label>
                                                                <input name="ward" type="text" id="ward" placeholder="Ward" value="<?php echo $_SESSION['ward'];?>"/>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-6 col-custom">
                                                            <div class="single-input-item mb-3">
                                                                <label for="district" class="required mb-1">District</label>
                                                                <input name="district" type="text" id="district" placeholder="District"value="<?php echo $_SESSION['district'];?>" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="single-input-item single-item-button">
                                                        <button type="submit" name="save" class="btn flosun-button secondary-btn theme-color  rounded-0">Save Changes</button>
                                                    </div>
                                                </form>
                                                <?php
    // Kiểm tra khi nào nút "Save Changes" được nhấn
if (isset($_POST['save'])) {
    // Xử lý các thay đổi trong thông tin người dùng ở đây (nếu cần)
    
    // Hiển thị thông báo và chuyển hướng người dùng đến trang login.php
    echo '<script>alert("Please log in again to view your account information");</script>';
    echo '<script>window.location.href = "login.php";</script>';
    exit; 
    }
?>


                                            </div>
                                        </div>
                                    </div> <!-- Single Tab Content End -->
                                </div>  
                            </div> <!-- My Account Tab Content End -->
                        </div>
                    </div> <!-- My Account Page End -->
                </div>
            </div>
        </div>
    </div>
    <!-- my account wrapper end -->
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

    <!-- Main JS -->
    <script src="assets/js/main.js"></script>


</body>


<!-- Mirrored from htmldemo.net/flosun/flosun/my-account.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:27 GMT -->
</html>