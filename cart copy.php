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
                        <h3 class="title-3">Shopping Cart</h3>
                        <ul>
                            <li><a href="index-3.php">Home</a></li>
                            <li>Shopping Cart</li>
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
                
                            <!-- Cart Table Area -->
                            <?php 
                                $con = mysqli_connect($db->servername, $db->username, $db->password, $db->dbname);

                                if(!$con) {
                                    die("Connection failed:".mysqli_connect_error());
                                }
                            
                                if(!isset($_SESSION['cart'])) {
                                    $_SESSION['cart'] = array();
                                }
                            
                                if(isset($_GET['action'])) {
                                    function update_cart() {
                                        if(isset($_POST['quantity']) && is_array($_POST['quantity'])) {
                                            foreach($_POST['quantity'] as $product_id => $quantity) {
                                                if($quantity == 0) {
                                                    unset($_SESSION['cart'][$product_id]);
                                                } else {
                                                    if(isset($_SESSION['cart'][$product_id])) {
                                                        if($_SESSION['cart'][$product_id] != $quantity) {
                                                            $_SESSION['cart'][$product_id] = $quantity;
                                                        }
                                                    } else {
                                                        $_SESSION['cart'][$product_id] = $quantity;
                                                    }
                                                }
                                            }
                                        }
                                    }
                                                                
                                    switch($_GET['action']) {
                                        case "add": 
                                            foreach($_POST['quantity'] as $product_id => $quantity) {
                                                if(isset($_SESSION['cart'][$product_id])) {
                                                    $_SESSION['cart'][$product_id] += $quantity;
                                                } else {
                                                    $_SESSION['cart'][$product_id] = $quantity;
                                                }
                                            }
                                            break;
                                        
                                        case "delete":
                                            if(isset($_GET['product_id'])) {
                                                unset($_SESSION['cart'][$_GET['product_id']]);
                                            }
                                            break;
                                        case "submit":
                                            if (isset($_POST['update-click'])) {
                                                update_cart(true);
                                            } elseif (isset($_POST['order-click'])) {
                                                if (!isset($_POST['paymentType'])) {
                                                    echo "<script>alert('Please select a payment method')</script>";
                                                    echo "<script>window.location='cart.php'</script>";
                                                    exit;
                                                }
                                        
                                                // Kiểm tra xem người dùng đã đăng nhập hay chưa
                                                if(isset($_SESSION['username'])) {
                                                    $username = $_SESSION['username'];

                                                    // Truy vấn để lấy user_id dựa trên username
                                                    $query_user_id = "SELECT id FROM tbl_user WHERE username = '$username'";
                                                    $result_user_id = mysqli_query($con, $query_user_id);

                                                    // Kiểm tra xem user_id có tồn tại không
                                                    if ($result_user_id && mysqli_num_rows($result_user_id) > 0) {
                                                        $row = mysqli_fetch_assoc($result_user_id);
                                                        $user_id = $row['id'];

                                                        // Xử lý việc lưu địa chỉ mới hoặc cũ vào tbl_address
                                                        if(isset($_POST['ship-box']) && $_POST['ship-box'] == 'on') {
                                                            $address = isset($_POST['address']) ? $_POST['address'] : '';
                                                            $street = isset($_POST['street']) ? $_POST['street'] : '';
                                                            $ward = isset($_POST['ward']) ? $_POST['ward'] : '';
                                                            $district = isset($_POST['district']) ? $_POST['district'] : '';

                                                            // Kiểm tra xem các trường input có được điền đầy đủ thông tin hay không
                                                            if(!empty($address) && !empty($street) && !empty($ward) && !empty($district)) {
                                                                // Thêm địa chỉ mới vào tbl_address
                                                                $full_address = "$address, $street, $ward, $district";
                                                                $query_insert_address = "INSERT INTO tbl_address (user_id, address, street, ward, district, full_address) VALUES ($user_id, '$address', '$street', '$ward', '$district', '$full_address')";
                                                                $result_insert_address = mysqli_query($con, $query_insert_address);

                                                                // Kiểm tra xem truy vấn chèn có thành công không
                                                                if (!$result_insert_address) {
                                                                    echo "Failed to insert new address.";
                                                                    exit;
                                                                }

                                                                // Lấy ID của địa chỉ mới được thêm vào tbl_address
                                                                $address_id = mysqli_insert_id($con);
                                                            } else {
                                                                echo "Please fill in all address fields.";
                                                                exit;
                                                            }
                                                        } else {
                                                            // Truy vấn để lấy địa chỉ cũ từ tbl_address
                                                            $query_address_id = "SELECT address_id FROM tbl_address WHERE user_id = $user_id";
                                                            $result_address_id = mysqli_query($con, $query_address_id);

                                                            // Kiểm tra xem địa chỉ có tồn tại không
                                                            if ($result_address_id && mysqli_num_rows($result_address_id) > 0) {
                                                                $row = mysqli_fetch_assoc($result_address_id);
                                                                $address_id = $row['address_id'];
                                                            } else {
                                                                echo "No address found for this user.";
                                                                exit;
                                                            }
                                                        }

                                                        // Tiếp tục xử lý việc đặt hàng
                                                        $total = 0;

                                                        // Lặp qua các sản phẩm trong giỏ hàng
                                                        foreach ($_SESSION['cart'] as $product_id => $quantity) {
                                                            // Lấy giá của sản phẩm từ bảng productttb
                                                            $query_price = "SELECT price FROM productttb WHERE prd_id = $product_id";
                                                            $result_price = mysqli_query($con, $query_price);

                                                            if ($result_price && mysqli_num_rows($result_price) > 0) {
                                                                $row = mysqli_fetch_assoc($result_price);
                                                                $price = $row['price'];
                                                                $total += $price * $quantity;

                                                                // Cập nhật số lượng đã bán trong bảng productttb
                                                                $query_update_quantity_sold = "UPDATE productttb SET total_quantity_sold = total_quantity_sold + $quantity WHERE prd_id = $product_id";
                                                                $result_update_quantity_sold = mysqli_query($con, $query_update_quantity_sold);

                                                                if (!$result_update_quantity_sold) {
                                                                    echo "Failed to update quantity sold for product ID: $product_id";
                                                                    exit;
                                                                }
                                                            } else {
                                                                echo "Product not found for ID: $product_id";
                                                                exit;
                                                            }
                                                        }

                                                        // Tạo mã đơn hàng và thêm thông tin đơn hàng vào tbl_order
                                                        $order_code = "DH" . rand(1000,100000);
                                                        $payment_method = $_POST['paymentType'];
                                                        $status = "Chưa xác nhận";
                                                        $query_insert_order = "INSERT INTO tbl_order (order_code, user_id, address_id, order_date, total, payment_method, status) VALUES ('$order_code', $user_id, $address_id, NOW(), $total, '$payment_method', '$status')";
                                                        $result_insert_order = mysqli_query($con, $query_insert_order);

                                                        if (!$result_insert_order) {
                                                            echo "Failed to place order.";
                                                            exit;
                                                        }

                                                        // Lấy ID của đơn hàng vừa thêm vào tbl_order
                                                        $order_id = mysqli_insert_id($con);

                                                        // Thêm chi tiết đơn hàng vào tbl_order_detail
                                                        foreach ($_SESSION['cart'] as $product_id => $quantity) {
                                                            $query_price = "SELECT price FROM productttb WHERE prd_id = $product_id";
                                                            $result_price = mysqli_query($con, $query_price);

                                                            if ($result_price && mysqli_num_rows($result_price) > 0) {
                                                                $row = mysqli_fetch_assoc($result_price);
                                                                $price = $row['price'];
                                                                $total_price = $price * $quantity;

                                                                $query_insert_detail = "INSERT INTO tbl_order_detail (order_id, product_id, quantity, price, total_price) VALUES ($order_id, $product_id, $quantity, $price, $total_price)";
                                                                $result_insert_detail = mysqli_query($con, $query_insert_detail);

                                                                if (!$result_insert_detail) {
                                                                    echo "Failed to insert order details.";
                                                                    mysqli_query($con, "ROLLBACK");
                                                                    exit; 
                                                                }
                                                            }
                                                        }

                                                        // Hoàn tất quá trình đặt hàng và xóa giỏ hàng
                                                        mysqli_query($con, "COMMIT");
                                                        unset($_SESSION['cart']);
                                                        echo "<script>alert('Order placed successfully! Your cart has been cleared.')</script>";
                                                        echo "<script>window.location='checkout.php'</script>";
                                                    } else {
                                                        // Xử lý trường hợp không tìm thấy người dùng
                                                        echo "<p>User not found.</p>";
                                                        exit;
                                                    }
                                                } else {
                                                    // Xử lý trường hợp người dùng chưa đăng nhập
                                                    echo "<p>User not logged in.</p>";
                                                    exit;
                                                }

                                            }
                                            break;
                                    }
                                        
                                }

                                if(!empty($_SESSION['cart'])) {
                                    $products = mysqli_query($con, "SELECT * FROM `productttb` WHERE `prd_id`IN (" . implode(",", array_keys($_SESSION['cart'])) . ")");
                                }
                            ?>
                            <script>
                                if (window.history.replaceState) {
                                    window.history.replaceState(null, null, window.location.href.split("?")[0]);
                                }
                            </script>
                <form action="cart.php?action=submit" method="POST">
                    <div class="row">
                        <div class="col-lg-12 col-custom">
                            <div class="cart-table table-responsive">
                                
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="pro-thumbnail">Image</th>
                                            <th class="pro-title">Product</th>
                                            <th class="pro-price">Price</th>
                                            <th class="pro-quantity">Quantity</th>
                                            <th class="pro-subtotal">Total</th>
                                            <th class="pro-remove">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                    
                                                if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                                                    $total = 0;
                                                    foreach ($_SESSION['cart'] as $product_id => $quantity) {
                                                        // Truy vấn để lấy thông tin sản phẩm từ database
                                                        $product = mysqli_query($con, "SELECT * FROM `productttb` WHERE `prd_id` = $product_id");
                                                        // Kiểm tra xem truy vấn có thành công không
                                                        if ($product && mysqli_num_rows($product) > 0) {
                                                            $row = mysqli_fetch_assoc($product);
                                                            
                                                // Tính tổng số lượng sản phẩm trong giỏ hàng
                                                $total_items = array_sum($_SESSION['cart']);
                                            
                                        ?> 
                                            <tr>
                                                    <input type="hidden" name="product_id" value="<?= $row['prd_id']?>">
                                                    <td name="product_img" class="pro-thumbnail"><a href="#"><img class="img-fluid" src="<?= $row['image']?>" alt="Product" /></a></td>
                                                    <td name="product_name" class="pro-title"><a href="#"><?= $row['prd_name']?></a></td>
                                                    <td name="product_price" class="pro-price"><span><?= number_format($row['price'], 0,",",".") ?>đ</span></td>
                                                    <td class="pro-quantity">
                                                        <div class="quantity">
                                                            <div class="cart-plus-minus">
                                                                <input name="quantity[<?= $row['prd_id']?>]" class="cart-plus-minus-box" value="<?= $_SESSION['cart'][$row['prd_id']]?>" type="text"/>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="pro-subtotal"><span><?= number_format($row['price'] * $_SESSION["cart"][$row['prd_id']] , 0,",",".") ?>đ</span></td>                                                
                                                <form action="cart.php?action=remove&id=$productid" method="post"> 
                                                <td class="pro-remove"><a href="cart.php?action=delete&product_id=<?= $row['prd_id'] ?>" class="pro-remove" style="font-size: 25px;"><i class="lnr lnr-trash"></i></a></td>
                                                </form>
                                            </tr>

                                        <?php
                                                    $total += $row['price'] * $_SESSION["cart"][$row['prd_id']]; 
                                                    }
                                                }  
                                            } else {
                                                // Nếu giỏ hàng trống, hiển thị thông báo
                                                echo "<tr><td colspan='6'>Your cart is empty</td></tr>";
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Cart Update Option -->
                            <div class="cart-update-option d-block d-md-flex justify-content-between"> 
                                <div class="apply-coupon-wrapper">
                                    
                                </div>
                                <div class="cart-update mt-sm-16">
                                    <input type="submit" class="btn flosun-button primary-btn rounded-0 black-btn" name="update-click" value="Update Cart">
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                    <div class="col-lg-6 col-12 col-custom">
                            <div class="checkbox-form">
                                <h3>Billing Details</h3>
                                <?php if(isset($_SESSION['username'])) : ?>
                                    <address>
                                        <p><strong><?php echo $_SESSION['name']; ?></strong></P>
                                        <p>Username: <?php echo $_SESSION['username']; ?></P>
                                        <p>Phone: <?php echo $_SESSION['phone'];?></p>
                                        <p>Email: <?php echo $_SESSION['email'];?></p>
                                        <div class="col-md-12 col-custom">
                                            <div class="checkout-form-list create-acc">
                                                <input id="cbox" type="checkbox">
                                                <label for="cbox">Edit Info?</label>
                                            </div>
                                            <div id="cbox-info" class="row checkout-form-list create-account">
                                                <div class="row">
                                                    <div class="col-md-6 col-custom">
                                                        <div class="checkout-form-list">
                                                            <label>Fullname <span class="required">*</span></label>
                                                            <input placeholder="Fullname" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-custom">
                                                        <div class="checkout-form-list">
                                                            <label>Username <span class="required">*</span></label>
                                                            <input placeholder="Username" type="text">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-custom">
                                                        <div class="checkout-form-list">
                                                            <label>Email <span class="required">*</span></label>
                                                            <input placeholder="Email" type="email">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-custom">
                                                        <div class="checkout-form-list">
                                                            <label>Phone <span class="required">*</span></label>
                                                            <input placeholder="Phone" type="text">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </address>
                                <?php else : ?>
                                    <p>User not logged in</p>
                                <?php endif; ?>

                                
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

                                    if(isset($_POST['paymentType'])) {
                                        // Kiểm tra nếu paymentType được thiết lập
                                        $paymentType = $_POST['paymentType']; // Lấy giá trị của paymentType
                                
                                        if ($paymentType === '1') {
                                            // Nếu paymentType là bank (giá trị 1)
                                
                                            // Kiểm tra xem người dùng đã nhập đủ thông tin về Bank và Number Bank chưa
                                            if (isset($_POST['bank_name']) && isset($_POST['account_number']) && !empty($_POST['bank_name']) && !empty($_POST['account_number'])) {
                                                // Nếu đã nhập đủ thông tin
                                
                                                // Lấy thông tin về Bank và Number Bank từ form
                                                $bankName = $_POST['bank_name'];
                                                $accountNumber = $_POST['account_number'];
                                
                                                // Tiến hành cập nhật thông tin đơn hàng và thêm thông tin thanh toán vào cơ sở dữ liệu
                                
                                                // Update tbl_order với payment_method = 1
                                                $query_update_order = "UPDATE tbl_order SET payment_method = '1' WHERE id = $order_id";
                                                $result_update_order = mysqli_query($con, $query_update_order);
                                                if (!$result_update_order) {
                                                    echo "Failed to update order payment method.";
                                                    exit;
                                                }
                                
                                                // Insert thông tin thanh toán vào tbl_payment
                                                $query_insert_payment = "INSERT INTO tbl_payment (order_id, bank_name, account_number) VALUES ($order_id, '$bankName', '$accountNumber')";
                                                $result_insert_payment = mysqli_query($con, $query_insert_payment);
                                                if (!$result_insert_payment) {
                                                    echo "Failed to insert payment information.";
                                                    exit;
                                                }
                                            } else {
                                                // Nếu chưa nhập đủ thông tin về Bank và Number Bank
                                
                                                // Hiển thị thông báo cảnh báo
                                                echo "<script>alert('Please enter both bank name and account number.')</script>";
                                                exit; // Ngăn người dùng đặt hàng
                                            }
                                        } else {
                                            // Nếu paymentType không phải là bank (giá trị 1)
                                
                                            // Cập nhật payment_method thành 0 trong tbl_order
                                            $query_update_order = "UPDATE tbl_order SET payment_method = '0' WHERE id = $order_id";
                                            $result_update_order = mysqli_query($con, $query_update_order);
                                            if (!$result_update_order) {
                                                echo "Failed to update order payment method.";
                                                exit;
                                            }
                                        }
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

                                <div class="different-address">
                                    <div class="ship-different-title">
                                        <div>
                                            <input id="ship-box" type="checkbox">
                                            <label for="ship-box">Ship to a different address?</label>
                                        </div>
                                    </div>
                                    <div id="ship-box-info" class="row mt-2">
                                        <div class="col-md-12 col-custom">
                                            <div class="checkout-form-list">
                                                <label>Address <span class="required">*</span></label>
                                                <input placeholder="Address" type="text" value="<?= isset($_SESSION['address']) ? $_SESSION['address'] : ''; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-custom">
                                            <div class="checkout-form-list">
                                                <label>Street <span class="required">*</span></label>
                                                <input placeholder="Street" type="text" value="<?= isset($_SESSION['street']) ? $_SESSION['street'] : ''; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-custom">
                                            <div class="checkout-form-list">
                                                <label>Ward <span class="required">*</span></label>
                                                <input placeholder="Ward" type="text" value="<?= isset($_SESSION['ward']) ? $_SESSION['ward'] : ''; ?>"> 
                                            </div>
                                        </div>
                                        <div class="col-md-12 col-custom">
                                            <div class="checkout-form-list">
                                                <label>District <span class="required">*</span></label>
                                                <input placeholder="District" type="text" value="<?= isset($_SESSION['district']) ? $_SESSION['district'] : ''; ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="order-notes mt-3">
                                        <div class="checkout-form-list checkout-form-list-2">
                                            <label>Order Notes</label>
                                            <textarea id="checkout-mess" cols="30" rows="10" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 col-custom your-order">
                        <!-- Cart Calculation Area -->
                        <div class="cart-calculator-wrapper">
                            <div class="cart-calculate-items">
                                <h3>Cart Totals</h3>
                                <div class="table-responsive">
                                    <table class="table">
                                    <tr>
                                    <td>Sub Total
                                        <h6>(<?= isset($_SESSION['cart']) ? $total_items . ' items' : '0 item' ?>)</h6>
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
                                        echo number_format($subtotal, 0,",",".") . " đ"; 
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
                                        <?php echo number_format($subtotal, 0,",",".") . " đ"; ?>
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
