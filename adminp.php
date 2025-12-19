<?php 
    require_once 'db.php';
    require_once 'createdb.php';
    session_start();
   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Modern Admin Dashboard</title>
    <link rel="stylesheet" href="tn.css">
    <link rel="stylesheet" href="./xoa.html">
    <link rel="stylesheet" href="./sua.html">
    <link rel="stylesheet" href="./them.html">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">

    <style>
        :root {
            --main-color: #22BAA0;
            --color-dark: #34425A;
            --text-grey: #B0B0B0;
        }

        * {
            margin: 0;
            padding: 0;
            text-decoration: none;
            list-style-type: none;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        table {
    width: 100%;
    border-collapse: collapse;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    text-align: center;
    vertical-align: middle;
}
td button {
    margin: 0 auto; /* căn giữa theo chiều ngang */
    display: block; /* để margin auto hoạt động */
}


th {
    background-color: #22BAA0;
    
}


        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* Custom scrollbar for table */
        table::-webkit-scrollbar {
            width: 5px;
        }

        table::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        table::-webkit-scrollbar-thumb {
            background: var(--color-dark);
        }

        table::-webkit-scrollbar-thumb:hover {
            background: var(--main-color);
        }
        .add {
            cursor: pointer;
        }

    .edit-link:hover {
        color: #22BAA0; 
    }

    .edit-link {
        color: black;
    }

    .delete-link:hover {
        color: red; 
    }

    .delete-link {
        color: black;
    }

    </style>
</head>
<body>
   <input type="checkbox" id="menu-toggle">
   <div class="sidebar">
        <div class="side-header">
            <h3>M<span>odern</span></h3>
        </div>

        <div class="side-content">
            <div class="profile">
                <div class="profile-img bg-img" style="background-image: url(./tn.jpg)"></div>
                <h4>Flosun</h4>
                <small>Admin Of This Page</small>
            </div>

            <div class="side-menu">
                <ul>
                    <li>
                        <a href="adhome.php">
                            <span class="las la-user-alt"></span>
                            <small>Users</small>
                        </a>
                    </li>
                    <li>
                        <a href="adminh.php">
                            <span class="las la-shopping-cart"></span>
                            <small>Orders</small>
                        </a>
                    </li>
                    <li>
                        <a href="adminp.php"  class="active">
                            <span class="las la-clipboard-list"></span>
                            <small>Products</small>
                        </a>
                    </li>

                    <li>
                        <a href="admino.php">
                            <span class="las la-tasks"></span>
                            <small>Totals</small>
                        </a>
                    </li>
                    <li>

                    <?php
                        echo" <a href=\"home.php?logout=true\">
                            <span class=\"las la-power-off\"></span>
                            <small>Logout</small>
                        </a>";
                    ?>
                        
                    </li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="main-content">
        
    <header>
            <div class="header-content">
                <label for="menu-toggle">
                    <span class="las la-bars"></span>
                </label>
            </div>
        </header>
        
        
        <main>   
            <div class="page-content">
                <div class="records table-responsive">
                    <div class="record-header">
                        <div class="add">
                            <a href="index_pro.php?page_layout=add">
                                <button> Add new Product </button>
                            </a>
                        </div>
                        <div class="browse add">
                            <form action="search-pro.php" method="POST">
                                <input type="search" name="content" placeholder="Search" class="record-search">
                                <button type="submit" name="btn">Search</button>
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
                            <table width="100%" class="table-container">
                                <thead>
                                    <tr>
                                        <th style="text-align: center;">ID</th>
                                        <th style="text-align: center;">Product's name</th>
                                        <th style="text-align: center;">Product images</th>
                                        <th style="text-align: center;">Product price</th>
                                        <th style="text-align: center; width: 35%;">Product Description</th>
                                        <th style="text-align: center;">Category</th>
                                        <th style="text-align: center; width: 5%;">Edit</th>
                                        <th style="text-align: center; width: 5%;">Delete</th>                
                                    </tr>
                                </thead>

                                <tbody>
                                <?php
                                    $search_content = isset($_GET['search']) ? $_GET['search'] : '';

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
                                            <td><?php echo number_format($row['price'], 0, ",", "."); ?>đ</td>
                                            <td><?php echo $row['description']; ?></td>
                                            <td><?php echo $row['cat_name']; ?></td>
                                            <td>
                                                <a class="edit-link" href="index_pro.php?page_layout=edit&id=<?php echo $row['prd_id']; ?>">Edit</a>
                                            </td>
                                            <td>
                                                <a class="delete-link" onclick="return confirmDelete('<?php echo $row['prd_name']; ?>', <?php echo $row['prd_id']; ?>)" href="#">Delete</a>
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

        
    </div>



</body>
</html>




