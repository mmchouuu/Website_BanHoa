<aside class="sidebar_widget widget-mt">
    <div class="widget_inner">
    <div class="widget-list widget-mb-1">
                            <h3 class="widget-title">Search</h3>
                            <div class="search-box">
                                <form action="search.php" method="POST">
                                    <div class="input-group">
                                        <input type="text" name="content" class="form-control" placeholder="Search Our Store" aria-label="Search Our Store">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="submit" name="btn">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
        <div class="widget-list widget-mb-1">
            <h3 class="widget-title">Menu Categories</h3>
            <!-- Widget Menu Start -->
            <nav>
                <ul class="mobile-menu p-0 m-0">
                    <li class="menu-item-has-children"><a href="shop-list-left.php?category=1">All Flowers</a></li>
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
        <div class="widget-list widget-mb-1">
    <h3 class="widget-title">Price Filter</h3>
    <!-- Widget Menu Start -->
    <form action="filter.php" method="POST">
        <div id="slider-range"></div>
        <!-- Thêm select box để chọn giá trị tối thiểu -->
        <select name="min_price" id="min_price">
            <option value="0">Min Price</option>
            <option value="200000">200000</option>
            <option value="250000">250000</option>
            <option value="300000">300000</option>

            <!-- Thêm các tùy chọn khác nếu cần -->
        </select>
        <!-- Thêm select box để chọn giá trị tối đa -->
        <select name="max_price" id="max_price">
            <option value="0">Max Price</option>
            <option value="250000">250000</option>
            <option value="300000">300000</option>
            <option value="350000">350000</option>
            <!-- Thêm các tùy chọn khác nếu cần -->
        </select>
        <!-- Sử dụng nút submit để gửi form -->
        <button type="submit" name="filter_by_price">Filter</button>
    </form>
    <!-- Widget Menu End -->
</div>

    </div>
</aside>








<div class="browse">
                            <form action="index_pro.php" method="GET">
                                <input type="search" name="search" placeholder="Search" class="record-search">
                                <button type="submit">Search</button>
                            </form>
                        </div>

                    </div>

                    <?php 
                    // $sql = "SELECT p.*, c.ca_name FROM productttb p LEFT JOIN categorytb c ON p.id_ca = c.id WHERE p.status != 'hidden'";
                    $sql = "SELECT p.*, c.cat_name FROM productttb p LEFT JOIN tbl_category c ON p.id_cat = c.id WHERE p.status != 'hidden'";

                    $result = mysqli_query($conn, $sql);
                    ?>
                    <div class="container-fluid">
                         <div class="card-body">
                            <table width="100%" class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th><span class="las la-sort"></span>Product's name</th>
                                        <th><span class="las la-sort"></span>Product images</th>
                                        <th><span class="las la-sort"></span>Product price</th>
                                        <th><span class="las la-sort"></span>Product Description</th>
                                        <th><span class="las la-sort"></span>Category</th>
                                        <th><span class="las la-sort"></span>Edit</th>
                                        <th><span class="las la-sort"></span>Delete</th>                
                                    </tr>
                                </thead>

                                <tbody>
                                <?php
                               
                                    $i = 1;
                                    while ($row = mysqli_fetch_assoc($result)) {
                                       // Kiểm tra trạng thái của sản phẩm
                                        // $statusClass = ($row['status'] === 'hidden') ? 'hidden' : ''; 
                                        // Ánh xạ giữa ca_name và id tương ứng
                                        $category_id = -1; // Giá trị mặc định nếu không tìm thấy id
                                        // switch ($row['ca_name']) {
                                        switch ($row['cat_name']) {

                                            case 'wedding flowers':
                                                $category_id = 0;
                                                break;
                                            case 'interior decor':
                                                $category_id = 1;
                                                break;
                                            // Thêm các trường hợp khác nếu cần
                                        }
                                ?>
                                            <tr >
                                            <td><?php echo $row['prd_id']; ?></td>
                                            <td><?php echo $row['prd_name']; ?></td>
                                            <td>
                                                <img style="width: 100px;" src="<?php echo $row['image']; ?>">
                                            </td>
                                            <td><?php echo $row['price']; ?></td>
                                            <td><?php echo $row['description']; ?></td>
                                            <td><?php echo $row['cat_name']; ?></td>
                                            <td>
                                                <a href="index_pro.php?page_layout=edit&id=<?php echo $row['prd_id']; ?>">Edit</a>
                                            </td>
                                            <td>
                                                <a onclick="return confirmDelete('<?php echo $row['prd_name']; ?>', <?php echo $row['prd_id']; ?>)" href="#">Delete</a>
                                            </td> 
                                        </tr> 
                                    <?php
                                        } 
                               
                                    ?>            
                                </tbody>
                            </table>
                        </div>
                        
                    </div>
                </div>
            </div>
        </main>

<script>
    function confirmDelete(productName, productId) {
        if (confirm("Are you sure you want to delete the product '" + productName + "'?")) {
            window.location.href = 'index_pro.php?page_layout=delete&id=' + productId;
        }
        return false; // Prevent default link behavior
    }

    
</script>