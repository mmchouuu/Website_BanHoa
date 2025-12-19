<?php
function component($productname, $productprice, $productimg, $productdes, $productid) {
 

    $element = "
    <div class=\"col-12 col-custom product-area\">
        <div class=\"product-item\">
            <div class=\"single-product position-relative mr-0 ml-0\">
                <div class=\"product-image\">
                    <a class=\"d-block\" href=\"product-details.php\">
                        <img src=\"$productimg\" alt=\"\" class=\"product-image-1 w-100\">
                        <img src=\"$productimg\" al\"\" class=\"product-image-2 position-absolute w-100\">
                    </a>
                </div>
                <form method=\"post\">
                    <input type='hidden' name='product_id' value='$productid'>
                    <div class=\"product-content\">
                        <div class=\"product-title\">
                            <h4 class=\"title-2\"> <a href=\"product-details.php
                            \" style=\"text-decoration: none;\">$productname</a></h4>
                        </div>
                        <div class=\"product-rating\">
                            
                        </div>
                        <div class=\"price-box\">
                            <span class=\"regular-price \">$productprice</span> 
                        </div>
                        <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>  
                        <button type=\"submit\" class=\"btn product-cart\" name=\"add\">Add to Cart</button>
                        </form>
                    </div>
                </form>
                
                <div class=\"product-content-listview\">
                    <div class=\"product-title\">
                        <h4 class=\"title-2\"> <a href=\"product-details.php
                        \" style=\"text-decoration: none;\">$productname</a></h4>
                    </div>
                    <div class=\"product-rating\">
                        
                    </div>
                    <div class=\"price-box\">
                        <span class=\"regular-price \">$productprice.đ</span>
                    </div>
                    <p class=\"desc-content\">$productdes</p>
                    <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>  
                        <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"add\">Add to Cart</button>
                        <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"buy\">Buy Now</button>
                    </form>
                </div>
            </div>
        </div>
    </div>";
    echo $element;
}


function component_inter($productname, $productprice, $productimg, $productdes, $productid) {
    // Danh sách các ID của các sản phẩm cần hiển thị
    $allowed_product_ids = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 11, 17, 18, 19, 21, 22, 23, 24, 25, 26, 28, 29);
    
    // Kiểm tra xem sản phẩm có trong danh sách được chỉ định hay không
    if (in_array($productid, $allowed_product_ids)) {
        // Kiểm tra xem sản phẩm có trong danh sách cần hiển thị số sao hay không
        $products_with_rating_5 = array(21, 28, 23, 2, 3, 6, 7, 11);
        if (in_array($productid, $products_with_rating_5)) {
            $rating = 5;
        } else {
            // Nếu không, tạo số sao ngẫu nhiên từ 3 đến 4
            $rating = rand(3, 4);
        }

        // Tạo chuỗi HTML cho số sao dựa trên số rating
        $rating_html = '';
        for ($i = 0; $i < $rating; $i++) {
            $rating_html .= '<i class="fa fa-star"></i>';
        }
        // Thêm số sao rỗng nếu cần
        for ($i = $rating; $i < 5; $i++) {
            $rating_html .= '<i class="fa fa-star-o"></i>';
        }

        // Tạo phần tử HTML cho sản phẩm
        $element = "
        <div class=\"col-12 col-custom product-area\">
            <div class=\"product-item\">
                <div class=\"single-product position-relative mr-0 ml-0\">
                    <div class=\"product-image\">
                        <a class=\"d-block\" href=\"product-details.php
                        \">
                            <img src=\"$productimg\" alt=\"\" class=\"product-image-1 w-100\">
                            <img src=\"$productimg\" al\"\" class=\"product-image-2 position-absolute w-100\">
                        </a>
                    </div>
                    <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>
                        <div class=\"product-content\">
                            <div class=\"product-title\">
                                <h4 class=\"title-2\"> <a href=\"product-details.php
                                \" style=\"text-decoration: none;\">$productname</a></h4>
                            </div>
                            <div class=\"product-rating\">
                                $rating_html
                            </div>
                            <div class=\"price-box\">
                                <span class=\"regular-price \">$productprice</span>
                            </div>
                            <form method=\"post\">
                                <input type='hidden' name='product_id' value='$productid'>  
                                <button type=\"submit\" class=\"btn product-cart\" name=\"add\">Add to Cart</button>
                            </form>
                        </div>
                    </form>
                    
                    <div class=\"product-content-listview\">
                        <div class=\"product-title\">
                            <h4 class=\"title-2\"> <a href=\"product-details.php
                            \" style=\"text-decoration: none;\">$productname</a></h4>
                        </div>
                        <div class=\"product-rating\">
                            $rating_html
                        </div>
                        <div class=\"price-box\">
                            <span class=\"regular-price \">$productprice.đ</span>
                        </div>
                        <p class=\"desc-content\">$productdes</p>
                        <form method=\"post\">
                            <input type='hidden' name='product_id' value='$productid'>  
                            <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"add\">Add to Cart</button>
                            <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"buy\">Buy Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>";
        echo $element;
    }
}


function component_wed($productname, $productprice, $productimg, $productdes, $productid) {
    // Danh sách các ID của các sản phẩm cần hiển thị
    $allowed_product_ids = array(10, 12, 13, 14, 15, 16, 20, 27, 30, 31, 32, 33, 34, 35, 36);
    
    // Kiểm tra xem sản phẩm có trong danh sách được chỉ định hay không
    if (in_array($productid, $allowed_product_ids)) {
        // Kiểm tra xem sản phẩm có trong danh sách cần hiển thị số sao hay không
        $products_with_rating_5 = array(10, 12, 15, 31, 32, 34, 35, 36);
        if (in_array($productid, $products_with_rating_5)) {
            $rating = 5;
        } else {
            // Nếu không, tạo số sao ngẫu nhiên từ 3 đến 4
            $rating = rand(3, 4);
        }

        // Tạo chuỗi HTML cho số sao dựa trên số rating
        $rating_html = '';
        for ($i = 0; $i < $rating; $i++) {
            $rating_html .= '<i class="fa fa-star"></i>';
        }
        // Thêm số sao rỗng nếu cần
        for ($i = $rating; $i < 5; $i++) {
            $rating_html .= '<i class="fa fa-star-o"></i>';
        }

        // Tạo phần tử HTML cho sản phẩm
        $element = "
        <div class=\"col-12 col-custom product-area\">
            <div class=\"product-item\">
                <div class=\"single-product position-relative mr-0 ml-0\">
                    <div class=\"product-image\">
                        <a class=\"d-block\" href=\"product-details.php
                        \">
                            <img src=\"$productimg\" alt=\"\" class=\"product-image-1 w-100\">
                            <img src=\"$productimg\" al\"\" class=\"product-image-2 position-absolute w-100\">
                        </a>
                    </div>
                    <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>
                        <div class=\"product-content\">
                            <div class=\"product-title\">
                                <h4 class=\"title-2\"> <a href=\"product-details.php
                                \" style=\"text-decoration: none;\">$productname</a></h4>
                            </div>
                            <div class=\"product-rating\">
                                $rating_html
                            </div>
                            <div class=\"price-box\">
                                <span class=\"regular-price \">$productprice</span>
                            </div>
                            <form method=\"post\">
                                <input type='hidden' name='product_id' value='$productid'>  
                                <button type=\"submit\" class=\"btn product-cart\" name=\"add\">Add to Cart</button>
                            </form>
                        </div>
                    </form>
                    
                    <div class=\"product-content-listview\">
                        <div class=\"product-title\">
                            <h4 class=\"title-2\"> <a href=\"product-details.php
                            \" style=\"text-decoration: none;\">$productname</a></h4>
                        </div>
                        <div class=\"product-rating\">
                            $rating_html
                        </div>
                        <div class=\"price-box\">
                            <span class=\"regular-price \">$productprice.đ</span>
                        </div>
                        <p class=\"desc-content\">$productdes</p>
                        <form method=\"post\">
                            <input type='hidden' name='product_id' value='$productid'>  
                            <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"add\">Add to Cart</button>
                            <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"buy\">Buy Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>";
        echo $element;
    }
}


function component_best($productname, $productprice, $productimg, $productdes, $productid) {
    // Danh sách các ID của các sản phẩm cần hiển thị
    $allowed_product_ids = array(10, 12, 15, 21, 31, 32, 34, 35, 36, 28, 23, 2, 3, 4, 6, 7, 11);
    
    // Kiểm tra xem sản phẩm có trong danh sách được chỉ định hay không
    if (in_array($productid, $allowed_product_ids)) {
        // Tạo số sao là 5 cho các ID được chỉ định
        $rating = 5;

        // Tạo chuỗi HTML cho số sao dựa trên số rating
        $rating_html = '';
        for ($i = 0; $i < $rating; $i++) {
            $rating_html .= '<i class="fa fa-star"></i>';
        }
        // Thêm số sao rỗng nếu cần
        for ($i = $rating; $i < 5; $i++) {
            $rating_html .= '<i class="fa fa-star-o"></i>';
        }

        // Tạo phần tử HTML cho sản phẩm
        $element = "
        <div class=\"col-12 col-custom product-area\">
            <div class=\"product-item\">
                <div class=\"single-product position-relative mr-0 ml-0\">
                    <div class=\"product-image\">
                        <a class=\"d-block\" href=\"product-details.php
                        \">
                            <img src=\"$productimg\" alt=\"\" class=\"product-image-1 w-100\">
                            <img src=\"$productimg\" al\"\" class=\"product-image-2 position-absolute w-100\">
                        </a>
                    </div>
                    <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>
                        <div class=\"product-content\">
                            <div class=\"product-title\">
                                <h4 class=\"title-2\"> <a href=\"product-details.php
                                \" style=\"text-decoration: none;\">$productname</a></h4>
                            </div>
                            <div class=\"product-rating\">
                                $rating_html
                            </div>
                            <div class=\"price-box\">
                                <span class=\"regular-price \">$productprice</span>
                            </div>
                            <form method=\"post\">
                                <input type='hidden' name='product_id' value='$productid'>  
                                <button type=\"submit\" class=\"btn product-cart\" name=\"add\">Add to Cart</button>
                            </form>
                        </div>
                    </form>
                    
                    <div class=\"product-content-listview\">
                        <div class=\"product-title\">
                            <h4 class=\"title-2\"> <a href=\"product-details.php
                            \" style=\"text-decoration: none;\">$productname</a></h4>
                        </div>
                        <div class=\"product-rating\">
                            $rating_html
                        </div>
                        <div class=\"price-box\">
                            <span class=\"regular-price \">$productprice.đ</span>
                        </div>
                        <p class=\"desc-content\">$productdes</p>
                        <form method=\"post\">
                            <input type='hidden' name='product_id' value='$productid'>  
                            <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"add\">Add to Cart</button>
                            <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"buy\">Buy Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>";
        echo $element;
    }
}


function component_new($productname, $productprice, $productimg, $productdes, $productid) {
    // Kiểm tra xem sản phẩm có trong danh sách từ 25 đến 35 không
    if ($productid >= 25 && $productid <= 35) {
        // Tạo số sao rỗng cho tất cả các sản phẩm
        $rating_html = '';
        for ($i = 0; $i < 5; $i++) {
            $rating_html .= '<i class="fa fa-star-o"></i>';
        }
    } else {
        // Tạo số sao ngẫu nhiên từ 3 đến 4 cho các sản phẩm có ID khác
        $rating = ($productid == 21 || $productid == 31 || $productid == 32 || $productid == 34 || $productid == 35 || $productid == 36) ? 5 : rand(3, 4);
        // Tạo chuỗi HTML cho số sao dựa trên số rating
        $rating_html = '';
        for ($i = 0; $i < $rating; $i++) {
            $rating_html .= '<i class="fa fa-star"></i>';
        }
        // Thêm số sao rỗng nếu cần
        for ($i = $rating; $i < 5; $i++) {
            $rating_html .= '<i class="fa fa-star-o"></i>';
        }
    }

    // Tạo phần tử HTML cho sản phẩm
    $element = "
    <div class=\"col-12 col-custom product-area\">
        <div class=\"product-item\">
            <div class=\"single-product position-relative mr-0 ml-0\">
                <div class=\"product-image\">
                    <a class=\"d-block\" href=\"product-details.php
                    \">
                        <img src=\"$productimg\" alt=\"\" class=\"product-image-1 w-100\">
                        <img src=\"$productimg\" alt=\"\" class=\"product-image-2 position-absolute w-100\">
                    </a>
                </div>
                <form method=\"post\">
                    <input type='hidden' name='product_id' value='$productid'>
                    <div class=\"product-content\">
                        <div class=\"product-title\">
                            <h4 class=\"title-2\"> <a href=\"product-details.php
                            \" style=\"text-decoration: none;\">$productname</a></h4>
                        </div>
                        <div class=\"product-rating\">
                            $rating_html
                        </div>
                        <div class=\"price-box\">
                            <span class=\"regular-price \">$productprice</span>
                        </div>
                        <form method=\"post\">
                            <input type='hidden' name='product_id' value='$productid'>  
                            <button type=\"submit\" class=\"btn product-cart\" name=\"add\">Add to Cart</button>
                        </form>
                    </div>
                </form>
                
                <div class=\"product-content-listview\">
                    <div class=\"product-title\">
                        <h4 class=\"title-2\"> <a href=\"product-details.php
                        \" style=\"text-decoration: none;\">$productname</a></h4>
                    </div>
                    <div class=\"product-rating\">
                        $rating_html
                    </div>
                    <div class=\"price-box\">
                        <span class=\"regular-price \">$productprice.đ</span>
                    </div>
                    <p class=\"desc-content\">$productdes</p>
                    <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>  
                        <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"add\">Add to Cart</button>
                        <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"buy\">Buy Now</button>
                    </form>
                </div>
            </div>
        </div>
    </div>";
    echo $element;
}




function inter($productname, $productprice, $productimg, $productdes, $productid) {
    // Danh sách các ID của các sản phẩm cần hiển thị
    $products_with_rating_5 = array(28, 23, 2, 3, 4, 6, 7, 11);
    
    // Kiểm tra xem ID của sản phẩm hiện tại có trong danh sách cho phép không
    if (in_array($productid, $products_with_rating_5)) {
        $rating = 5;

        // Tạo chuỗi HTML cho số sao dựa trên số rating
        $rating_html = '';
        for ($i = 0; $i < $rating; $i++) {
            $rating_html .= '<i class="fa fa-star"></i>';
        }
        // Thêm số sao rỗng nếu cần
        for ($i = $rating; $i < 5; $i++) {
            $rating_html .= '<i class="fa fa-star-o"></i>';
        }

        // Tạo phần tử HTML cho sản phẩm
        $element = "
        <div class=\"col-12 col-custom product-area\">
            <div class=\"product-item\">
                <div class=\"single-product position-relative mr-0 ml-0\">
                    <div class=\"product-image\">
                        <a class=\"d-block\" href=\"product-details.php
                        \">
                            <img src=\"$productimg\" alt=\"\" class=\"product-image-1 w-100\">
                            <img src=\"$productimg\" alt=\"\" class=\"product-image-2 position-absolute w-100\">
                        </a>
                    </div>
                    <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>
                        <div class=\"product-content\">
                            <div class=\"product-title\">
                                <h4 class=\"title-2\"> <a href=\"product-details.php
                                \" style=\"text-decoration: none;\">$productname</a></h4>
                            </div>
                            <div class=\"product-rating\">
                                $rating_html
                            </div>
                            <div class=\"price-box\">
                                <span class=\"regular-price\">$productprice</span>
                            </div>
                            <form method=\"post\">
                                <input type='hidden' name='product_id' value='$productid'>  
                                <button type=\"submit\" class=\"btn product-cart\" name=\"add\">Add to Cart</button>
                            </form>
                        </div>
                    </form>
                    
                    <div class=\"product-content-listview\">
                        <div class=\"product-title\">
                            <h4 class=\"title-2\"> <a href=\"product-details.php
                            \" style=\"text-decoration: none;\">$productname</a></h4>
                        </div>
                        <div class=\"product-rating\">
                            $rating_html
                        </div>
                        <div class=\"price-box\">
                            <span class=\"regular-price\">$productprice.đ</span>
                        </div>
                        <p class=\"desc-content\">$productdes</p>
                        <form method=\"post\">
                            <input type='hidden' name='product_id' value='$productid'>  
                            <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"add\">Add to Cart</button>
                        <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"buy\">Buy Now</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>";

        // Hiển thị sản phẩm
        echo $element;
    }
}


function wed($productname, $productprice, $productimg, $productdes, $productid) {
    // Danh sách các ID của các sản phẩm cần hiển thị với số sao là 5
    $products_with_rating_5 = array(10, 12, 15, 21, 31, 32, 34, 35, 36);
    
    // Kiểm tra xem ID của sản phẩm hiện tại có trong danh sách cho phép không
    if (in_array($productid, $products_with_rating_5)) {
        $rating = 5;

        // Tạo chuỗi HTML cho số sao dựa trên số rating
        $rating_html = '';
        for ($i = 0; $i < $rating; $i++) {
            $rating_html .= '<i class="fa fa-star"></i>';
        }

        // Tạo phần tử HTML cho sản phẩm
        $element = "
        <div class=\"col-12 col-custom product-area\">
            <div class=\"product-item\">
                <div class=\"single-product position-relative mr-0 ml-0\">
                    <div class=\"product-image\">
                        <a class=\"d-block\" href=\"product-details.php
                        \">
                            <img src=\"$productimg\" alt=\"\" class=\"product-image-1 w-100\">
                            <img src=\"$productimg\" alt=\"\" class=\"product-image-2 position-absolute w-100\">
                        </a>
                    </div>
                    <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>
                        <div class=\"product-content\">
                            <div class=\"product-title\">
                                <h4 class=\"title-2\"> <a href=\"product-details.php
                                \" style=\"text-decoration: none;\">$productname</a></h4>
                            </div>
                            <div class=\"product-rating\">
                                $rating_html
                            </div>
                            <div class=\"price-box\">
                                <span class=\"regular-price\">$productprice</span>
                            </div>
                            <form method=\"post\">
                                <input type='hidden' name='product_id' value='$productid'>  
                                <button type=\"submit\" class=\"btn product-cart\" name=\"add\">Add to Cart</button>
                            </form>
                        </div>
                    </form>
                    
                    <div class=\"product-content-listview\">
                        <div class=\"product-title\">
                            <h4 class=\"title-2\"> <a href=\"product-details.php
                            \" style=\"text-decoration: none;\">$productname</a></h4>
                        </div>
                        <div class=\"product-rating\">
                            $rating_html
                        </div>
                        <div class=\"price-box\">
                            <span class=\"regular-price\">$productprice.đ</span>
                        </div>
                        <p class=\"desc-content\">$productdes</p>
                        <form method=\"post\">
                            <input type='hidden' name='product_id' value='$productid'>  
                            <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"add\">Add to Cart</button>
                        <button type=\"submit\" class=\"btn product-cart button-icon flosun-button dark-btn\" name=\"buy\">Buy Now</button>
                    </div>
                </div>
            </div>
        </div>";

        // Hiển thị sản phẩm
        echo $element;
    }
}


function indexstart($productname, $productprice, $productimg, $productid) {
    // Danh sách các ID của các sản phẩm cần hiển thị với số sao là 5
    $products_with_rating_5 = array(1,2,3,4,4,5,);
    
    // Kiểm tra xem ID của sản phẩm hiện tại có trong danh sách cho phép không
    if (in_array($productid, $products_with_rating_5)) {
        $rating = 5;

        // Tạo chuỗi HTML cho số sao dựa trên số rating
        $rating_html = '';
        for ($i = 0; $i < $rating; $i++) {
            $rating_html .= '<i class="fa fa-star"></i>';
        }
        $element = " 
        <div class=\"single-item swiper-slide\">
            <!--Single Product Start-->
            <div class=\"single-product position-relative mb-30\">
                <div class=\"product-image\">
                    <a class=\"d-block\" href=\"product-details.php\">
                        <img src=\"$productimg\" alt=\"\" class=\"product-image-1 w-100\">
                        <img src=\"$productimg\" alt=\"\" class=\"product-image-2 position-absolute w-100\">
                    </a>
                    <div class=\"add-action d-flex flex-column position-absolute\">
                        <a href=\"#exampleModalCenter\" title=\"Quick View\" data-bs-toggle=\"modal\" data-bs-target=\"#exampleModalCenter\">
                            <i class=\"lnr lnr-eye\" data-toggle=\"tooltip\" data-placement=\"left\" title=\"Quick View\"></i>
                        </a>
                    </div>
                </div>
                <div class=\"product-content\">
                    <div class=\"product-title\">
                        <h4 class=\"title-2\"> <a href=\"product-details.php\">$productname</a></h4>
                    </div>
                    <div class=\"product-rating\">
                        $rating_html
                    </div>
                    <div class=\"price-box\">
                        <span class=\"regular-price \">$productprice</span>
                    </div>
                    <form method=\"post\">
                        <input type='hidden' name='product_id' value='$productid'>  
                        <button type=\"submit\" class=\"btn product-cart\" name=\"add\">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>";

    echo $element;
    }
}


function detail($productname, $productprice, $productimg, $productid) {
    $element = "
    <div class=\"row\">
    <div class=\"col-lg-5 offset-lg-0 col-md-8 offset-md-2 col-custom\">
        <div class=\"product-details-img\">
            <div class=\"single-product-img swiper-container gallery-top popup-gallery\">
                <div class=\"swiper-wrapper\">
                    <div class=\"swiper-slide\">
                        <a class=\"w-100\" href=\"assets/images/product/large-size/1.jpg\">
                            <img class=\"w-100\" src=\"assets/images/product/large-size/1.jpg\" alt=\"Product\">
                        </a>
                    </div>
                    <div class=\"swiper-slide\">
                        <a class=\"w-100\" href=\"assets/images/product/large-size/2.jpg\">
                            <img class=\"w-100\" src=\"assets/images/product/large-size/2.jpg\" alt=\"Product\">
                        </a>
                    </div>
                    <div class=\"swiper-slide\">
                        <a class=\"w-100\" href=\"assets/images/product/large-size/3.jpg\">
                            <img class=\"w-100\" src=\"assets/images/product/large-size/3.jpg\" alt=\"Product\">
                        </a>
                    </div>
                    <div class=\"swiper-slide\">
                        <a class=\"w-100\" href=\"assets/images/product/large-size/4.jpg\">
                            <img class=\"w-100\" src=\"assets/images/product/large-size/4.jpg\" alt=\"Product\">
                        </a>
                    </div>
                    <div class=\"swiper-slide\">
                        <a class=\"w-100\" href=\"assets/images/product/large-size/5.jpg\">
                            <img class=\"w-100\" src=\"assets/images/product/large-size/5.jpg\" alt=\"Product\">
                        </a>
                    </div>
                    <div class=\"swiper-slide\">
                        <a class=\"w-100\" href=\"assets/images/product/large-size/6.jpg\">
                            <img class=\"w-100\" src=\"assets/images/product/large-size/6.jpg\" alt=\"Product\">
                        </a>
                    </div>
                </div>
            </div>
            <div class=\"single-product-thumb swiper-container gallery-thumbs\">
                <!-- <div class=\"swiper-wrapper\">
                    <div class=\"swiper-slide\">
                        <img src=\"assets/images/product/small-size/1.jpg\" alt=\"Product\">
                    </div>
                    <div class=\"swiper-slide\">
                        <img src=\"assets/images/product/small-size/2.jpg\" alt=\"Product\">
                    </div>
                    <div class=\"swiper-slide\">
                        <img src=\"assets/images/product/small-size/3.jpg\" alt=\"Product\">
                    </div>
                    <div class=\"swiper-slide\">
                        <img src=\"assets/images/product/small-size/4.jpg\" alt=\"Product\">
                    </div>
                    <div class=\"swiper-slide\">
                        <img src=\"assets/images/product/small-size/5.jpg\" alt=\"Product\">
                    </div>
                    <div class=\"swiper-slide\">
                        <img src=\"assets/images/product/small-size/6.jpg\" alt=\"Product\">
                    </div>
                </div> -->
                <!-- Add Arrows -->
                <div class=\"swiper-button-next swiper-button-white\"><i class=\"lnr lnr-arrow-right\"></i></div>
                <div class=\"swiper-button-prev swiper-button-white\"><i class=\"lnr lnr-arrow-left\"></i></div>
            </div>
        </div>
    </div>
    <div class=\"col-lg-7 col-custom\">
        <div class=\"product-summery position-relative\">
            <div class=\"product-head mb-3\">
                <h2 class=\"product-title\">Sample product</h2>
            </div>
            <div class=\"price-box mb-2\">
                <span class=\"regular-price\">$80.00</span>
                <span class=\"old-price\"><del>$90.00</del></span>
            </div>
            <div class=\"product-rating mb-3\">
                <i class=\"fa fa-star\"></i>
                <i class=\"fa fa-star\"></i>
                <i class=\"fa fa-star\"></i>
                <i class=\"fa fa-star-o\"></i>
                <i class=\"fa fa-star-o\"></i>
            </div>
            <div class=\"sku mb-3\">
                <span>SKU: 12345</span>
            </div>
            <p class=\"desc-content mb-5\">I must explain to you how all this mistaken idea of denouncing pleasure and praising pain was born and I will give you a complete account of the system, and expound the actual teachings of the great explorer of the truth, the master-builder of human happiness.</p>
            <div class=\"quantity-with_btn mb-5\">
                <div class=\"quantity\">
                    <div class=\"cart-plus-minus\">
                        <input class=\"cart-plus-minus-box\" value=\"0\" type=\"text\">
                        <div class=\"dec qtybutton\">-</div>
                        <div class=\"inc qtybutton\">+</div>
                    </div>
                </div>
                <div class=\"add-to_cart\">
                    <a class=\"btn product-cart button-icon flosun-button dark-btn\" href=\"./login.html\">Add to cart</a>
                    <a class=\"btn flosun-button secondary-btn secondary-border rounded-0\" href=\"./login.html\">Buy Now</a>
                </div>
            </div>
            <div class=\"social-share mb-4\">
                <span>Share :</span>
                <a href=\"#\"><i class=\"fa fa-facebook-square facebook-color\"></i></a>
                <a href=\"#\"><i class=\"fa fa-twitter-square twitter-color\"></i></a>
                <a href=\"#\"><i class=\"fa fa-linkedin-square linkedin-color\"></i></a>
                <a href=\"#\"><i class=\"fa fa-pinterest-square pinterest-color\"></i></a>
            </div>
            <!-- <div class=\"payment\">
                <a href=\"#\"><img class=\"border\" src=\"assets/images/payment/payment-icon.png\" alt=\"Payment\"></a>
            </div> -->
        </div>
    </div>
</div>
    ";
}




function cartElement($productimg, $productname, $productprice, $productid) {
    $element = "
            <tr>
                <form action=\"cart.php?action=remove&id=$productid\" method=\"post\"> 
                <input type=\"hidden\" name=\"product_id\" value=\"$productid\">
                    <td name=\"product_img\"class=\"pro-thumbnail\"><a href=\"#\"><img class=\"img-fluid\" src=\"$productimg\" alt=\"Product\" /></a></td>
                    <td name=\"product_name\"class=\"pro-title\"><a href=\"#\">$productname</a></td>
                    <td name=\"product_price\" class=\"pro-price\"><span>$productprice</span></td>
                    <td class=\"pro-quantity\">
                        <div class=\"quantity\">
                            <div class=\"cart-plus-minus\">
                                <input name=\"quantity\" class=\"cart-plus-minus-box\" value=\"1\" type=\"text\">
                                <div class=\"dec qtybutton\">-</div>
                                <div class=\"inc qtybutton\">+</div>
                                <div class=\"dec qtybutton\"><i class=\"fa fa-minus\"></i></div>
                                <div class=\"inc qtybutton\"><i class=\"fa fa-plus\"></i></div>
                            </div>
                        </div>
                    </td>
                    <td class=\"pro-subtotal\"><span>$productprice</span></td>
                    <td class=\"pro-remove\"><button type=\"submit\" name=\"remove\" class=\"pro-remove\" style=\"font-size: 25px;\"><i class=\"lnr lnr-trash\"></i></button></td>
                </form>
            </tr> ";

    echo $element;
};

function checkout($productname, $productprice, $productid) {
    $element = "
    <form action=\"cart.php?action=remove&id=$productid\" method=\"post\"> 
    <tr class=\"cart_item\">
    <td class=\"cart-product-name\"> $productname<strong class=\"product-quantity\">
    × 1</strong></td>
        <td class=\"cart-product-total text-center\"><span class=\"amount\">$productprice</span></td>
    </tr>
    </form>
    ";

    echo $element;
}

