<?php 
    session_start();

    require_once('createdb.php');
    require_once('component.php');

    $database = new createdb("Productdb", "Productttb");

    // Số sản phẩm trên mỗi trang
    $results_per_page = 12;

    // Xác định trang hiện tại
    $page = isset($_GET['page']) ? $_GET['page'] : 1;

    // Tính chỉ mục bắt đầu của sản phẩm trên trang hiện tại
    $start_index = ($page - 1) * $results_per_page;

    // Lấy dữ liệu sản phẩm cho trang hiện tại
    $result = $database->getDataWithLimit($start_index, $results_per_page);
    
?>



<!doctype html>
<html class="no-js" lang="en">


<!-- Mirrored from htmldemo.net/flosun/flosun/shop-list-left.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:17 GMT -->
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


    <style>
       /* Kiểu CSS cho thanh công cụ cửa hàng */
.shop_toolbar_wrapper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 30px;
}

.shop_toolbar_wrapper form {
    display: flex;
    align-items: center;
}

.shop_toolbar_wrapper input[type="text"],
.shop_toolbar_wrapper select {
    margin-right: 10px;
    padding: 8px 12px;
    border: 1px solid #dddddd; /* Sửa lại màu border */
    border-radius: 3px;
    font-size: 14px;
    line-height: 1.6; /* Đặt line-height cho phù hợp */
    font-weight: 400; /* Đặt font-weight cho phù hợp */
    color: #484848; /* Đặt màu chữ cho phù hợp */
    font-family: "Poppins", sans-serif; /* Đặt font-family cho phù hợp */
}

.shop_toolbar_wrapper select {
    width: 150px;
}

.shop_toolbar_wrapper button[type="submit"] {
    background-color: #ff5722;
    color: #fff;
    border: none;
    border-radius: 3px;
    padding: 8px 12px;
    cursor: pointer;
    font-size: 14px;
    line-height: 1.6; /* Đặt line-height cho phù hợp */
    font-weight: 400; /* Đặt font-weight cho phù hợp */
    font-family: "Poppins", sans-serif; /* Đặt font-family cho phù hợp */
}

.shop_toolbar_wrapper button[type="submit"]:hover {
    background-color: #e64a19;
}

/* Kiểu CSS cho dropdown menu */
.shop_toolbar_wrapper select {
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: url('data:image/svg+xml;utf8,<svg fill="%23333" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24"><path d="M7 10l5 5 5-5z"/></svg>');
    background-repeat: no-repeat;
    background-position-x: 95%;
    background-position-y: center;
}

.shop_toolbar_wrapper select:focus {
    outline: none;
    border-color: #ff5722;
}

/* Kiểu CSS cho nút Filter */
.shop_toolbar_wrapper button[type="submit"] {
    background-color: #000;
    color: #fff;
    border: none;
    border-radius: 3px;
    padding: 8px 12px;
    cursor: pointer;
    font-size: 14px;
    line-height: 1.6; /* Đặt line-height cho phù hợp */
    font-weight: 400; /* Đặt font-weight cho phù hợp */
    font-family: "Poppins", sans-serif; /* Đặt font-family cho phù hợp */
}

.shop_toolbar_wrapper button[type="submit"]:hover {
    background-color: #E72463;
}

    </style>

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
                        <h3 class="title-3">FLowers Sidebar</h3>
                        <ul>
                            <li><a href="index-3.html">Home</a></li>
                            <li>Flowers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Shop Main Area Start Here -->
    <div class="shop-main-area">
    <div class="container container-default custom-area">
        <div class="row flex-row-reverse">
            <div class="col-lg-3 col-12 col-custom">
                <!-- Sidebar Widget Start -->
                <aside class="sidebar_widget widget-mt">
                    <div class="widget_inner">
                        <div class="widget-list widget-mb-1">
                            <h3 class="widget-title">Menu Categories</h3>
                            <!-- Widget Menu Start -->
                            <nav>
                            <ul class="mobile-menu p-0 m-0">
                    <li class="menu-item-has-children"><a href="shop-list-left-login.php?category=1">All Flowers</a></li>
                    <li class="menu-item-has-children"><a href="shop-list-left-wed-login.php?category=2">Wedding Flowers</a></li>
                    <li class="menu-item-has-children"><a href="shop-list-left-inter-login.php?category=3">Interior Decor</a></li>
                    <li class="menu-item-has-children">New Flowers
                        <ul class="dropdown">
                            <li><a href="shop-list-left-new-inter.php?category=4">Interior Decor</a></li>
                            <li><a href="shop-list-left-new-wed.php?category=5">Wedding Flowers</a></li>
                        </ul>
                    </li>
                    <li class="menu-item-has-children">Best Seller
                        <ul class="dropdown">
                            <li class="menu-item-has-children"><a href="shop-list-left-best-inter.php?category=6">Interior Decor</a>
                            <li class="menu-item-has-children"><a href="shop-list-left-best-wed.php?category=7">Wedding Flowers</a>
                        </ul>
                    </li>
                </ul>
                            </nav>
                            <!-- Widget Menu End -->
                        </div> 

                    </div>
                </aside>
                <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Thêm thư viện jQuery UI -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<script>
    $(function() {
        // Khởi tạo cây trượt
        $("#slider-range").slider({
            range: true,
            min: 200000,
            max: 400000,
            values: [0, 400000],
            slide: function(event, ui) {
                $("#min_price").val(ui.values[0]);
                $("#max_price").val(ui.values[1]);
            }
        });
        // Hiển thị giá trị mặc định
        $("#min_price").val($("#slider-range").slider("values", 0));
        $("#max_price").val($("#slider-range").slider("values", 1));
    });
</script>
                <!-- Sidebar Widget End -->
            </div>
            <div class="col-lg-9 col-12 col-custom widget-mt">
                <!--shop toolbar start-->
                <div class="shop_toolbar_wrapper mb-30">
                    <div class="shop_toolbar_btn">
                        <button data-role="grid_list" type="button" class="active btn-list" title="List"><i class="fa fa-th-list"></i></button>
                        <button data-role="grid_3" type="button" class="btn-grid-3" title="Grid"><i class="fa fa-th"></i></button>
                    </div>
                    <form action="search-mul.php" method="GET">
                        <input type="text" name="search" placeholder="Search">
                        <select name="category">
                            <option value="">All Flowers</option>
                            <option value="1">Wedding Flowers</option>
                            <option value="2">Interior Decor</option>
                            <!-- Thêm các tùy chọn khác nếu cần -->
                        </select>
                        <!-- Dropdown menu cho giá tối thiểu -->
                        <select name="min_price">
                            < <option value="0">Min Price</option>
                                <option value="200000">200000</option>
                                <option value="250000">250000</option>
                                <option value="300000">300000</option>
                            <!-- Thêm các tùy chọn khác nếu cần -->
                        </select>
                        <!-- Dropdown menu cho giá tối đa -->
                        <select name="max_price">
                        <option value="0">Max Price</option>
                                <option value="250000">250000</option>
                                <option value="300000">300000</option>
                                <option value="350000">350000</option>
                            <!-- Thêm các tùy chọn khác nếu cần -->
                        </select>
                        <button type="submit">Filter</button>
                    </form>

                    <!-- <div class="shop-select">
                        <form class="d-flex flex-column w-100" action="#">
                            <div class="form-group">
                                <select class="form-control nice-select w-100">
                                    <option selected value="1">Alphabetically, A-Z</option>
                                    <option value="2">Alphabetically, Z-A</option>
                                    <option value="4">Low to high</option>
                                    <option value="5">High to low</option>
                                </select>
                            </div>
                        </form>
                    </div> -->
                </div>
                <!--shop toolbar end-->
                <!-- Shop Wrapper Start -->
                <div class="row shop_wrapper grid_list">
                    <?php 
                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            // Kiểm tra nếu sản phẩm có trạng thái là 'hidden', bỏ qua và không hiển thị nó
                            if ($row['status'] === 'hidden') {
                                continue;
                            }
                            // Kiểm tra nếu id_cat của sản phẩm là 1 thì mới hiển thị sản phẩm
                            if ($row['id_cat'] == 1) {
                    ?>
                    <div class="col-12 col-custom product-area">
                        <div class="product-item">
                            <div class="single-product position-relative mr-0 ml-0">
                                <div class="product-image">
                                    <a class="d-block" href="product-details.php?id=<?php echo $row['prd_id'];?>">
                                        <img src="<?php echo $row['image']; ?>" alt="" class="product-image-1 w-100">
                                        <img src="<?php echo $row['image']; ?>" alt="" class="product-image-2 position-absolute w-100">
                                    </a>
                                </div>
                                <input type='hidden' name='product_id' value='<?php echo $row['prd_id']; ?>'>
                                <div class="product-content">
                                    <div class="product-title">
                                        <h4 class="title-2"> <a href="product-details.php?id=<?php echo $row['prd_id'];?>"
                                                style="text-decoration: none;"><?php echo $row['prd_name'];?></a></h4>
                                    </div>
                                    <div class="product-rating">

                                    </div>
                                    <div class="price-box">
                                        <span class="regular-price "><?php echo number_format($row['price'], 0,",","."); ?>đ</span>
                                    </div>
                                    <form method="POST" action="cart.php?action=add">
                                        <input type='hidden' name='product_id' value='<?php echo $row['prd_id']; ?>'>
                                        <input type='hidden' name='quantity[<?=$row['prd_id']?>]' value='1'>
                                        <input type="submit" class="btn product-cart" name="add" value="Add to Cart" />
                                    </form>
                                </div>

                                <div class="product-content-listview">
                                    <div class="product-title">
                                        <h4 class="title-2"> <a href="product-details.php?id=<?php echo $row['prd_id'];?>"
                                                style="text-decoration: none;"><?php echo $row['prd_name']; ?></a></h4>
                                    </div>
                                    <div class="product-rating">

                                    </div>
                                    <div class="price-box">
                                        <span class="regular-price "><?php echo number_format($row['price'], 0,",","."); ?>đ</span>
                                    </div>
                                    <p class="desc-content"><?php echo $row['description']; ?></p>
                                    <form method="POST" action="cart.php?action=add">
                                        <input type='hidden' name='product_id' value='<?php echo $row['prd_id']; ?>'>
                                        <input type='hidden' name='quantity[<?=$row['prd_id']?>]' value='1' min="1">
                                        <input type="submit" class="btn product-cart button-icon flosun-button dark-btn" name="add"
                                            value="Add to Cart" />
                                        <input type="submit" class="btn product-cart button-icon flosun-button dark-btn" name="buy"
                                            value="Buy Now" />
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                            } // Kết thúc kiểm tra id_cat
                        } // Kết thúc vòng lặp while
                    } // Kết thúc kiểm tra $result
                    ?>
                </div>

                <!-- Shop Wrapper End -->
                <!-- Bottom Toolbar Start -->
                <div class="row">
                    <div class="col-sm-12 col-custom">
                        <div class="toolbar-bottom">
                            <div class="pagination">
                            <ul>
                                    <?php
                                    // Lấy số lượng sản phẩm
                                    $num_rows = $database->getNumRows();
                                    // Tính số lượng trang
                                    $num_pages = ceil($num_rows / $results_per_page);

                                    // Hiển thị nút chuyển trang
                                    for ($i = 1; $i <= $num_pages; $i++) {
                                        echo "<li " . ($page == $i ? "class='current'" : "") . "><a href='?page=" . $i . "'>" . $i . "</a></li>";
                                    }
                                    ?>
                                </ul>
                            </div>
                            <p class="desc-content text-center text-sm-right mb-0">Showing <?php echo min($num_rows, $results_per_page * $page); ?> of <?php echo $num_rows; ?> results</p>
                        </div>
                    </div>
                </div>
                <!-- Bottom Toolbar End -->
            </div>
        </div>
    </div>
</div>
    <!-- Shop Main Area End Here -->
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

    <!-- Modal -->
    <div class="modal flosun-modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="close close-button" data-bs-dismiss="modal" aria-label="Close">
                    <span class="close-icon" aria-hidden="true">x</span>
                </button>
                <div class="modal-body">
                    <div class="container-fluid custom-area">
                        <div class="row">
                            <div class="col-md-6 col-custom">
                                <div class="modal-product-img">
                                    <a class="w-100" href="#">
                                        <img class="w-100" src="assets/images/product/large-size/1.jpg" alt="Product">
                                    </a>
                                </div>
                            </div>
                            <div class="col-md-6 col-custom">
                                <div class="modal-product">
                                    <div class="product-content">
                                        <div class="product-title">
                                            <h4 class="title">Product dummy name</h4>
                                        </div>
                                        <div class="price-box">
                                            <span class="regular-price ">$80.00</span>
                                            <span class="old-price"><del>$90.00</del></span>
                                        </div>
                                        <div class="product-rating">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star-o"></i>
                                            <i class="fa fa-star-o"></i>
                                            <span>1 Review</span>
                                        </div>
                                        <p class="desc-content">we denounce with righteous indignation and dislike men who are so beguiled and demoralized by the charms of pleasure of the moment, so blinded by desire, that they cannot foresee the pain and trouble that are bound to ensue; and equal blame bel...</p>
                                        <form class="d-flex flex-column w-100" action="#">
                                            <div class="form-group">
                                                <select class="form-control nice-select w-100">
                                                    <option>S</option>
                                                    <option>M</option>
                                                    <option>L</option>
                                                    <option>XL</option>
                                                    <option>XXL</option>
                                                </select>
                                            </div>
                                        </form>
                                        <div class="quantity-with-btn">
                                            <div class="quantity">
                                                <div class="cart-plus-minus">
                                                    <input class="cart-plus-minus-box" value="0" type="text">
                                                    <div class="dec qtybutton">-</div>
                                                    <div class="inc qtybutton">+</div>
                                                    <div class="dec qtybutton"><i class="fa fa-minus"></i></div>
                                                    <div class="inc qtybutton"><i class="fa fa-plus"></i></div>
                                                </div>
                                            </div>
                                            <div class="add-to_btn">
                                                <a class="btn product-cart button-icon flosun-button dark-btn" href="cart.html">Add to cart</a>
                                                <a class="btn flosun-button secondary-btn rounded-0" href="wishlist.html">Add to wishlist</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Start -->
    <a class="scroll-to-top" href="#">
        <i class="lnr lnr-arrow-up"></i>
    </a>
    <!-- Scroll to Top End -->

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


<!-- Mirrored from htmldemo.net/flosun/flosun/shop-list-left.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:18 GMT -->
</html>