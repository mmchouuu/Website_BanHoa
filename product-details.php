<?php 
    session_start();

    require_once('createdb.php');
    require_once('component.php');

    $database = new createdb("Productdb", "Productttb");

    
    // Xử lý khi người dùng thêm sản phẩm vào giỏ hàng
// if(isset($_POST['add'])){
//     if(isset($_SESSION['cart'])) {
//         $item_array_id = array_column($_SESSION['cart'], "product_id");

//         if(in_array($_POST['product_id'], $item_array_id)) {
//             echo "<script>alert('Product is already added in the cart')</script>";
//             // echo "<script>window.location='shop-list-left.php'</script>";
//         } else {
//             $count = count($_SESSION['cart']);
//             $item_array = array(
//                 'product_id' => $_POST['product_id'],
//                 'quantity' => $_POST['quantity'][$_POST['product_id']] // Lấy số lượng từ mảng dữ liệu
//             );

//             $_SESSION['cart'][$count] = $item_array;
//         }
        
//     } else {
//         $item_array = array(
//             'product_id' => $_POST['product_id'],
//             'quantity' => $_POST['quantity'][$_POST['product_id']] // Lấy số lượng từ mảng dữ liệu
//         );

//         $_SESSION['cart'][0] = $item_array;
//     }

//     // Refresh session cart
//     $_SESSION['cart'] = array_values($_SESSION['cart']);
// }


    
?>


<!doctype html>
<html class="no-js" lang="en">


<!-- Mirrored from htmldemo.net/flosun/flosun/product-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:18 GMT -->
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
                        <h3 class="title-3">Flowers Details</h3>
                        <ul>
                            <li><a href="home.php">Home</a></li>
                            <li>FLowers Details</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Breadcrumb Area End Here -->
    <!-- Single Product Main Area Start -->
    <div class="single-product-main-area">
        <div class="container container-default custom-area">
        <?php 
            if(isset($_GET['id'])) {
                $product_id = $_GET['id'];
            
                $database = new createdb("Productdb", "Productttb");
            
                // Lấy thông tin của sản phẩm từ cơ sở dữ liệu
                $product = getProductById($database, $product_id);
            
                if(!empty($product)) {
            ?>
            <div class="row">
                <div class="col-lg-5 offset-lg-0 col-md-8 offset-md-2 col-custom">
                    <div class="product-details-img">
                        <div class="single-product-img swiper-container gallery-top popup-gallery">
                        <a class="d-block" href="product-details.php?id=<?php echo $product['prd_id'];?>">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <a class="w-100" href="<?php echo $product['image']; ?>">
                                        <img class="w-100" src="<?php echo $product['image']; ?>" alt="Product">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-custom">
                    <div class="product-summery position-relative">
                    <input type='hidden' name='product_id' value='<?php echo $product['prd_id']; ?>'>
                        <div class="product-head mb-3">
                            <h2 class="product-title"><?php echo $product['prd_name']; ?></h2>
                        </div>
                        <div class="price-box mb-2">
                            <span class="regular-price"><?php echo number_format($product['price'], 0,",","."); ?>đ</span>
                        </div>
                        <div class="product-rating mb-3">
                            <!-- <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star-o"></i>
                            <i class="fa fa-star-o"></i> -->
                        </div>
                        <p class="desc-content mb-5"><?php echo $product['description']; ?></p>
                        <form method="POST" action="cart.php?action=add">
                            <div class="quantity">
                                <div class="cart-plus-minus">
                                    <input name='quantity[<?=$product['prd_id']?>]' class="cart-plus-minus-box" value="1" type="text">
                                    <div class="dec qtybutton">-</div>
                                    <div class="inc qtybutton">+</div>
                                </div>
                            </div>
                            <br>
                            <div class="add-to_cart">
                                <input type='hidden' name='product_id' value='<?php echo $product['prd_id']; ?>'>  
                                <input type="submit" class="btn product-cart button-icon flosun-button dark-btn" name="add" value="Add to Cart"/>
                                <input type="submit" class="btn product-cart button-icon flosun-button dark-btn" name="buy" value="Buy Now"/>
                            </div>
                        </form> 
                        <br>
                        <div class="social-share mb-4">
                            <span>Share :</span>
                            <a href="#"><i class="fa fa-facebook-square facebook-color"></i></a>
                            <a href="#"><i class="fa fa-twitter-square twitter-color"></i></a>
                            <a href="#"><i class="fa fa-linkedin-square linkedin-color"></i></a>
                            <a href="#"><i class="fa fa-pinterest-square pinterest-color"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
                } else {
                    echo "<p>Không tìm thấy thông tin sản phẩm.</p>";
                }
            } else {
                echo "<p>Không có id sản phẩm được xác định.</p>";
            }

                // Hàm lấy thông tin sản phẩm dựa trên id từ database
                function getProductById($database, $product_id) {
                    $result = $database->getData();

                    if(mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            if ($row['prd_id'] == $product_id) {
                                return $row;
                            }
                        }
                    }
                    
                    return array(); // Trả về một mảng rỗng nếu không tìm thấy sản phẩm
                }
                ?>
            <div class="row mt-no-text">
                <div class="col-lg-12 col-custom">
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link text-uppercase" id="profile-tab" data-bs-toggle="tab" href="#connect-2" role="tab" aria-selected="false">Information about fresh flowers</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-uppercase" id="home-tab" data-bs-toggle="tab" href="#connect-1" role="tab" aria-selected="true">Shipping Policy</a>
                        </li>
                    </ul>
                    <div class="tab-content mb-text" id="myTabContent">
                        <div class="tab-pane fade" id="connect-1" role="tabpanel" aria-labelledby="home-tab">
                            <div class="shipping-policy">
                                <h4 class="title-3 mb-4">Shipping policy for our store</h4>
                                <p class="desc-content mb-2">We aim to provide efficient and reliable shipping services to our customers. Here's an overview of our shipping policy:</p>
                                <ul class="policy-list mb-2">
                                    <li style="list-style: none;">1. Processing Time: Orders will typically be processed and shipped within 2 to 3 business days after placement. Please note that this processing time does not include weekends or public holidays.</li>
                                    <li style="list-style: none;">2. Shipping Days: Our shipping services operate from Monday to Friday. Orders placed on weekends or public holidays will be processed on the next business day.</li>
                                    <li style="list-style: none;">3. Delivery Time: The delivery time may vary depending on your location and the shipping method chosen at checkout. Once your order has been shipped, you will receive a tracking number to monitor the status of your delivery.</li>
                                    <li style="list-style: none;">4. Weekend Shipping: Please be aware that we do not offer shipping services on weekends. Orders placed on Fridays after the cutoff time, or during weekends and public holidays, will be processed on the next available business day.</li>
                                    <li style="list-style: none;">5. Shipping Restrictions: Due to the nature of our products being fresh flowers, we currently only offer shipping services within the Ho Chi Minh City area. We apologize for any inconvenience this may cause to customers residing outside this region.</li>
                                </ul>
                                <p class="desc-content mb-2">If you have any questions or concerns regarding our shipping policy, please don't hesitate to contact our customer service team for assistance. Thank you for choosing Flosun!</p>
                            </div>
                        </div>
                        <div class="tab-pane fade show active" id="connect-2" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="shipping-policy">
                            <h4 class="title-3 mb-4">Caring for Fresh Flowers</h4>
                                <p class="desc-content mb-2">Taking care of fresh flowers ensures their longevity and helps maintain their beauty. Here are some tips on how to properly care for your fresh flowers:</p>
                                <ul class="policy-list mb-2">
                                    <li style="list-style: none;">1. Trim the Stems: Upon receiving your flowers, trim about an inch off the stems at a diagonal angle. This allows the flowers to better absorb water.</li>
                                    <li style="list-style: none;">2. Use Clean Water: Fill a clean vase with lukewarm water and add flower food, if provided. Change the water every two days to keep it fresh and free from bacteria.</li>
                                    <li style="list-style: none;">3. Remove Leaves: Remove any leaves that will be submerged in water, as they can cause bacterial growth. This helps keep the water clean and prevents the flowers from wilting prematurely.</li>
                                    <li style="list-style: none;">4. Avoid Direct Sunlight and Heat: Place your flower arrangement in a cool, shaded area away from direct sunlight and heat sources. Exposure to heat and sunlight can cause flowers to wilt faster.</li>
                                    <li style="list-style: none;">5. Regularly Check Water Levels: Check the water level in the vase daily and top up as needed. Fresh flowers absorb a lot of water, especially in the first few days after being cut.</li>
                                    <li style="list-style: none;">6. Prune as Needed: Remove any wilted or dead flowers and foliage from the arrangement to maintain its appearance and prolong the life of the remaining flowers.</li>
                                    <li style="list-style: none;">7. Keep Away from Ripening Fruit: Keep fresh flowers away from ripening fruit, as they release ethylene gas, which can cause flowers to deteriorate more quickly.</li>
                                    <li style="list-style: none;">8. Handle with Care: Handle your fresh flowers gently to avoid damaging the delicate petals and stems.</li>
                                </ul>
                                <p class="desc-content mb-2">By following these simple care tips, you can ensure that your fresh flowers stay vibrant and beautiful for as long as possible. Enjoy the beauty and fragrance they bring to your home or office!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Single Product Main Area End -->
    <!--Product Area Start-->
    <div class="product-area mt-text-3">
        <div class="container custom-area-2 overflow-hidden">
            <div class="row">
                <!--Section Title Start-->
                <div class="col-12 col-custom">
                    <div class="section-title text-center mb-30">
                        <span class="section-title-1">The Most Trendy</span>
                        <h3 class="section-title-3">Best Seller</h3>
                    </div>
                </div>
                <!--Section Title End-->
            </div>
            <div class="row product-row">
                <div class="col-12 col-custom">
                    <div class="product-slider swiper-container anime-element-multi">
                        <div class="swiper-wrapper">
                            <?php
                                // Lấy dữ liệu sản phẩm từ hàm getall_pro()
                                $result = $database->getDataSold();
                                // Kiểm tra xem có dữ liệu sản phẩm không
                                if ($result && mysqli_num_rows($result) > 0) {
                                    $count = 0; // Đếm số lượng sản phẩm trong mỗi hàng

                                    // Lặp qua danh sách sản phẩm và hiển thị chúng
                                    while ($product = mysqli_fetch_assoc($result)) {
                                        if ($product['status'] === 'hidden') {
                                            continue; // Bỏ qua sản phẩm ẩn
                                        }
                                        $prd_name = $product["prd_name"];
                                        $image = $product["image"];
                                        $price = $product["price"];

                                        // Bắt đầu một hàng mới nếu đã qua sản phẩm đầu tiên và $count % 4 == 0
                                        if ($count % 4 == 0 && $count != 0) {
                                            echo '
                                            <div class="single-item swiper-slide">';
                                        }
                            ?>
                            <div class="single-item swiper-slide">
                                <div class="single-product position-relative mb-30">
                                    <div class="product-image">
                                        <a class="d-block" href="product-details.php?id=<?php echo $product['prd_id'];?>">
                                            <img src="<?php echo $image; ?>" alt="" class="product-image-1 w-100">
                                            <img src="<?php echo $image; ?>" alt="" class="product-image-2 position-absolute w-100">
                                        </a>
                                        <span class="onsale">Best!</span>
                                    </div>
                                    <div class="product-content">
                                        <div class="product-title">
                                            <h4 class="title-2"> <a class="d-block" href="product-details.php?id=<?php echo $product['prd_id'];?>"><?php echo $prd_name; ?></a></h4>
                                        </div>
                                        <div class="price-box">
                                            <span class="regular-price"><?php echo number_format($price, 0, ",", "."); ?>đ</span>
                                        </div>
                                        <form method="POST" action="cart.php?action=add">
                                            <input type='hidden' name='product_id' value='<?php echo $product['prd_id']; ?>'>
                                            <input type='hidden' name='quantity[<?=$product['prd_id']?>]' value='1'>  
                                            <input type="submit" class="btn product-cart" name="add" value="Add to Cart"/>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php
                                        $count++;
                                        // Kết thúc một hàng nếu đã đủ 4 sản phẩm hoặc không còn sản phẩm nào nữa
                                        if ($count % 4 == 0 || $count == mysqli_num_rows($result)) {
                                            echo '</div>'; // Kết thúc hàng
                                        }
                                    }
                                } else {
                                    echo "Không có sản phẩm nào.";
                                }
                            ?>
                        </div>
                        <div class="swiper-pagination default-pagination"></div>
                    </div>
                </div>    
            </div>
        </div>
    </div>
    <!--Product Area End-->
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


<!-- Mirrored from htmldemo.net/flosun/flosun/product-details.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 04 Dec 2022 05:03:25 GMT -->
</html>