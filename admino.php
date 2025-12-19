<?php
session_start();
include "connect.php";
include "logout.php";
include "statusad.php";
if(isset($_POST['save'])) {
    $username = $_POST['username'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $birthday = $_POST['birthday'];
    $phone = $_POST['phone'];

    // Cập nhật thông tin người dùng trong cơ sở dữ liệu
    $sql = "UPDATE tbl_user SET name='$name', email='$email', birthday='$birthday', phone='$phone' WHERE username='$username'";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['update_success'] = "Vui lòng đăng nhập lại để xem thông tin được cập nhật.";
    } else {
        $_SESSION['err_success'] = "Lỗi khi cập nhật dữ liệu: " . $conn->error;
    }
}

// Đóng kết nối
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Modern Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="ka.css">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="./assets/fonts/fontawesome-free-6.4.2-web/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Merriweather+Sans:wght@300;400;500;600&display=swap');

    /* Biến root */
:root {
    --main-color: #22BAA0;
    --color-dark: #34425A;
    --text-grey: #B0B0B0;
}

/* Thiết lập các thuộc tính mặc định */
* {
    margin: 0;
    padding: 0;
    text-decoration: none;
    list-style-type: none;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

/* Thiết lập kiểu cho table chính */
table {
    width: 100%;
    border-collapse: collapse;
}

/* Thiết lập kiểu cho các thẻ th và td trong table chính */
table, th, td {
    border: 1px solid #ddd;
}

th, td {
    text-align: center;
    vertical-align: middle;
}

/* Căn giữa nút trong ô td */
td button {
    margin: 0 auto;
    display: block;
}

/* Màu nền cho thẻ th */
th {
    background-color: var(--main-color);
    color: white;
}

/* Màu nền cho các dòng chẵn */
tr:nth-child(even) {
    background-color: #f2f2f2;
}

/* Tuỳ chỉnh thanh cuộn cho table */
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

/* Thiết lập kiểu cho nút xem thông tin chi tiết */
.view-button {
    background-color: #ddd;
    border: none;
    color: black;
    padding: 10px 13px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    margin: 4px 2px;
    cursor: pointer;
    border-radius: 4px;
    transition-duration: 0.4s;
}

/* Hiệu ứng hover cho nút xem thông tin chi tiết */
.view-button:hover {
    background-color: #B0B0B0;
}

/* Thiết lập kiểu cho overlay */
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
    display: none;
    overflow-y: auto; /* Cho phép cuộn nếu nội dung quá dài */
}

/* Thiết lập kiểu cho nội dung trong overlay */
.overlay-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 20px;
    border-radius: 5px;
    width: 1200px;
    max-width: 100%; /* Chiều rộng tối đa là 100% của viewport */
    max-height: 90%; /* Chiều cao tối đa là 90% của viewport */
    overflow-y: auto; /* Cho phép cuộn nếu nội dung quá dài */
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
}

/* Thiết lập kiểu cho nút đóng */
.overlay-content .close-button {
    margin-top: 10px;
    background-color: #e74c3c;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.overlay-content .close-button:hover {
    background-color: #c0392b;
}

.input-style {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box; /* Đảm bảo rằng padding không làm tăng kích thước của input */
    margin-bottom: 10px;
}

.input-style:focus {
    border-color: #22BAA0; /* Thay đổi màu border khi input được focus */
    outline: none; /* Loại bỏ viền khi input được focus */
    box-shadow: 0 0 5px #22BAA0; /* Hiệu ứng shadow khi input được focus */
}

.bank-button {
    background-color: #22BAA0; 
    color: black; 
    border: none; 
    padding: 10px 10px; 
    border-radius: 4px;
    cursor: pointer; 
    transition: background-color 0.3s ease; 
}

.bank-button:hover {
    background-color: #1a7d71; 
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
                        <a href="adminp.php">
                            <span class="las la-clipboard-list"></span>
                            <small>Products</small>
                        </a>
                    </li>

                    <li>
                        <a href="admino.php"  class="active">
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
                <div class="analytics">
                </div>
                <div class="records table-responsive">
                    <div class="record-header">
                    <div class="add browse">
                        <span> Time: </span>
                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <label for="from_date">From:</label>
                            <input type="date" id="from_date" name="from_date">
                            <label for="to_date">To:</label>
                            <input type="date" id="to_date" name="to_date">
                            <button type="submit" name="submit">Save</button>
                        </form>
                    </div>
                    </div>
                    <div>
                        <table width="100%" class="table-container">
                                <?php
                                    // Kết nối đến cơ sở dữ liệu
                                    $conn = mysqli_connect('localhost', 'root', '', 'Productdb');

                                    // Kiểm tra kết nối
                                    if (!$conn) {
                                        die("Connection failed: " . mysqli_connect_error());
                                    }

                                    // Khởi tạo câu truy vấn cơ bản
                                    $sql = "SELECT u.id AS user_id, u.name AS user_name, u.phone AS user_phone, u.email AS user_email, 
                                    a.address AS user_address, a.street AS user_street, a.ward AS user_ward, a.district AS user_district
                                    FROM tbl_user u
                                    JOIN tbl_address a ON u.id = a.user_id";

                                    // Kiểm tra nếu người dùng đã nhập ngày "From" và "To"
                                    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit']) && !empty($_POST['from_date']) && !empty($_POST['to_date'])) {
                                    $from_date = date('Y-m-d', strtotime($_POST['from_date']));
                                    $to_date = date('Y-m-d', strtotime($_POST['to_date']));

                                    // Thêm điều kiện lọc theo ngày đặt hàng vào câu truy vấn
                                    $sql .= " INNER JOIN tbl_order o ON u.id = o.user_id";

                                    if (!empty($from_date) && !empty($to_date)) {
                                        $sql .= " WHERE o.order_date BETWEEN '$from_date' AND '$to_date'";
                                    }

                                    // Sắp xếp kết quả truy vấn theo tổng giá trị đơn hàng (total) từ lớn đến bé
                                    $sql .= " GROUP BY u.id ORDER BY SUM(o.total) DESC";

                                    // Thêm điều kiện LIMIT 5 để chỉ in ra tối đa 5 kết quả
                                    $sql .= " LIMIT 5";
                                    }

                                    // Thực hiện truy vấn SQL
                                    $result = mysqli_query($conn, $sql);

                                    // Kiểm tra kết quả truy vấn
                                    if (!$result) {
                                        die("Error executing query: " . mysqli_error($conn));
                                    }

                                                if (mysqli_num_rows($result) > 0) {
                                                    $order_count = 1;
                                                    // In ra tiêu đề của bảng
                                                    echo "<table>
                                                            <thead>
                                                                <tr>
                                                                    <th style=\"text-align: center;\">ID</th>
                                                                    <th style=\"text-align: center;\">Name</th>
                                                                    <th style=\"text-align: center;\">Phone</th>
                                                                    <th style=\"text-align: center;\">Email</th>
                                                                    <th style=\"text-align: center;\">Full Address</th>
                                                                    <th style=\"text-align: center;\">Orders</th>
                                                                    <th style=\"text-align: center;\">Total</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>";
                                                
                                                            while ($row = mysqli_fetch_assoc($result)) {
                                                                $total_orders = 0; 
                                                                echo "<tr>
                                                                        <td style=\"text-align: center;\">{$order_count}</td>
                                                                        <td style=\"text-align: center;\">{$row['user_name']}</td>
                                                                        <td style=\"text-align: center;\">{$row['user_phone']}</td>
                                                                        <td style=\"text-align: center;\">{$row['user_email']}</td>
                                                                        <td style=\"text-align: center;\">{$row['user_address']}, {$row['user_street']}, {$row['user_ward']}, {$row['user_district']}</td>
                                                                        <td style=\"text-align: center;\">
                                                                            <button class=\"view-button\" onclick=\"showOrders({$row['user_id']})\">View</button>
                                                                            <div id=\"overlay{$row['user_id']}\" class=\"overlay\" style=\"display: none;\">
                                                                                <div class=\"overlay-content\">
                                                                                    <div class=\"overlay-table\" id=\"orderDetails\">
                                                                                        <h3 style=\"text-align: center; color:#22BAA0;\">Orders</h3>
                                                                                        <br>
                                                                                        <table>
                                                                                            <thead>
                                                                                                <tr>
                                                                                                    <th>STT</th>
                                                                                                    <th style=\"text-align: center;\">ID</th>
                                                                                                    <th style=\"text-align: center;\">Order Date</th>
                                                                                                    <th style=\"text-align: center;\">Delivery Date</th>
                                                                                                    <th style=\"text-align: center;\">Payment Method</th>
                                                                                                    <th style=\"text-align: center;\">Status</th>
                                                                                                    <th style=\"text-align: center;\">Total</th>
                                                                                                    <th style=\"text-align: center;\">Action</th>
                                                                                                </tr>
                                                                                            </thead>
                                                                                            <tbody>";
                                                                                            $order_count++;
                                                                                    $user_id = $row['user_id'];
                                                                                    $orders_sql = "SELECT * FROM tbl_order WHERE user_id = $user_id";
                                                    
                                                                        // Thực hiện truy vấn SQL
                                                                        $orders_result = mysqli_query($conn, $orders_sql);
                                                    
                                                                        // Kiểm tra kết quả truy vấn
                                                                        if (!$orders_result) {
                                                                            die("Error executing query: " . mysqli_error($conn));
                                                                        }
                                                    
                                                                        $stt = 1;
                                                                        while ($order_row = mysqli_fetch_assoc($orders_result)) {
                                                                        echo "<tr>
                                                                                <td>{$stt}</td>
                                                                                <td style=\"text-align: center;\">{$order_row['order_code']}</td>
                                                                                <td style=\"text-align: center;\">{$order_row['order_date']}</td>
                                                                                <td style=\"text-align: center;\">{$order_row['delivery_date']}</td>
                                                                                <td style=\"text-align: center;\">";

                                                                                if ($order_row['payment_method'] == 0) {
                                                                                    echo "<button class=\"bank-button\">Cash</button>";
                                                                                } elseif ($order_row['payment_method'] == 1) {
                                                                                    // Lấy order_id từ $order_row
                                                                                    $order_id = $order_row['id'];
                                                                                
                                                                                    // Truy vấn để lấy thông tin tài khoản ngân hàng từ bảng tbl_payment
                                                                                    $payment_query = "SELECT bank_name, account_number FROM tbl_payment WHERE order_id = $order_id";
                                                                                    $payment_result = mysqli_query($conn, $payment_query);
                                                                                
                                                                                    if ($payment_result && mysqli_num_rows($payment_result) > 0) {
                                                                                        $payment_info = mysqli_fetch_assoc($payment_result);
                                                                                
                                                                                        // Hiển thị nút để xem thông tin ngân hàng
                                                                                        echo "<button class=\"bank-button\" onclick=\"showBankForm($order_id)\">Bank</button>
                                                                                              <div id=\"bankOverlay$order_id\" class=\"overlay\" style=\"display: none;\">
                                                                                                  <div class=\"overlay-content\">
                                                                                                      <h3 style=\"text-align: center; color:#22BAA0;\">Bank Information</h3>
                                                                                                      <br>";
                                                                                
                                                                                        // Hiển thị thông tin tài khoản ngân hàng
                                                                                        echo "<p style=\"text-align: left;\"><strong>Bank Name:</strong> <input type=\"text\" value=\"{$payment_info['bank_name']}\" class=\"input-style\"/></p>
                                                                                              <p style=\"text-align: left;\"><strong>Account Number:</strong> <input type=\"text\" value=\"{$payment_info['account_number']}\" class=\"input-style\"/></p>";
                                                                                
                                                                                        echo "<button class=\"close-button\" onclick=\"hideBankForm($order_id)\">Close</button>
                                                                                              </div>
                                                                                          </div>";
                                                                                    } else {
                                                                                        // Nếu không tìm thấy thông tin tài khoản ngân hàng
                                                                                        echo "<span style=\"color: red;\">Bank account information not found</span>";
                                                                                    }
                                                                                } else {
                                                                                    echo "Unknown";
                                                                                }
                                                                                
                                                                                echo "</td>
                                                                                <td style=\"text-align: center;\">{$order_row['status']}</td>
                                                                                <td style=\"text-align: center;\">" . number_format($order_row['total'], 0, ",", ".") . "đ</td>
                                                                                <td style=\"text-align: center;\">
                                                                                    <button class=\"view-button\" onclick=\"viewOrder({$order_row['id']})\">View</button>
                                                                                    <div id=\"overlay{$order_row['id']}\" class=\"overlay\" style=\"display: none;\">
                                                                                        <div class=\"overlay-content\">
                                                                                            <div class=\"overlay-table\" id=\"orderDetails{$order_row['id']}\">
                                                                                                <h3 style=\"text-align: center; color:#22BAA0;\">Your Order</h3>
                                                                                                <div>Code Orders: {$order_row['order_code']}</div>
                                                                                                <div>Time: {$order_row['order_date']}</div>
                                                                                                <div style=\"text-align: left;\">Name: {$row['user_name']}</div>
                                                                                                <div style=\"text-align: left;\">Phone: {$row['user_phone']}</div>
                                                                                                <div style=\"text-align: left;\">Address: {$row['user_address']}, {$row['user_street']}, {$row['user_ward']}, {$row['user_district']}</div>
                                                                                                <div style=\"text-align: left;\">";
                                                                                            ?>

                                                                                            <div style="text-align: left;"> 
                                                                                                <?php 
                                                                                                if ($order_row['payment_method'] == 0) {
                                                                                                    echo "Payment Method: Cash Payment";
                                                                                                } elseif ($order_row['payment_method'] == 1) {
                                                                                                    echo "Payment Method: Bank Payment";
                                                                                                }
                                                                                                ?> 
                                                                                            </div>

                                                                                            <?php
                                                                                                echo "<br>
                                                                                                <table>
                                                                                                    <thead>
                                                                                                        <tr>
                                                                                                            <th style=\"text-align: center;\">STT</th>
                                                                                                            <th style=\"text-align: center;\">Image</th>
                                                                                                            <th style=\"text-align: center;\">Name</th>
                                                                                                            <th style=\"text-align: center;\">Quantity</th>
                                                                                                            <th style=\"text-align: center;\">Price</th>
                                                                                                            <th style=\"text-align: center;\">Total</th>
                                                                                                        </tr>
                                                                                                    </thead>
                                                                                                    <tbody>";
                                                                                                        // Truy vấn để lấy thông tin sản phẩm của đơn hàng từ bảng tbl_order_detail
                                                                                                        $order_id = $order_row['id'];
                                                                                                        $order_detail_sql = "SELECT * FROM tbl_order_detail WHERE order_id = $order_id";
                                                                                                        $order_detail_result = mysqli_query($conn, $order_detail_sql);
                                                                                                        $order_number = 1;
                                                                                    
                                                                                                        if (mysqli_num_rows($order_detail_result) > 0) {
                                                                                                            while ($order_detail_row = mysqli_fetch_assoc($order_detail_result)) {
                                                                                                                // Truy vấn để lấy thông tin sản phẩm từ bảng productttb
                                                                                                                $product_id = $order_detail_row['product_id'];
                                                                                                                $product_sql = "SELECT * FROM productttb WHERE prd_id = $product_id";
                                                                                                                $product_result = mysqli_query($conn, $product_sql);
                                                                                                                $product_row = mysqli_fetch_assoc($product_result);
                                                                                    
                                                                                                                echo "<tr>
                                                                                                                        <td style=\"text-align: center;\">{$order_number}</td>
                                                                                                                        <td style=\"text-align: center;\"><img src=\"{$product_row['image']}\" alt=\"Product Image\" style=\"max-width: 100px;\"></td>
                                                                                                                        <td style=\"text-align: center;\">{$product_row['prd_name']}</td>
                                                                                                                        <td style=\"text-align: center;\">{$order_detail_row['quantity']}</td>
                                                                                                                        <td style=\"text-align: center;\">" . number_format($product_row['price'], 0, ",", ".") . "đ</td>
                                                                                                                        <td style=\"text-align: center;\">" . number_format($order_detail_row['total_price'], 0, ",", ".") . "đ</td>
                                                                                                                    </tr>";
                                                                                                                $order_number++;
                                                                                                            }
                                                                                                        }
                                                                                                echo "</tbody>
                                                                                                </table>
                                                                                                <br>
                                                                                                <button class=\"close-button\" onclick=\"hideOrderDetails({$order_row['id']})\">Close</button>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </td>
                                                                              </tr>";
                                                                              
                                                                        $total_orders += $order_row['total']; // Cộng thêm giá trị total của mỗi đơn hàng vào tổng đơn hàng
                                                                        $stt++;
                                                                    }
                                                
                                                                    echo "
                                                                        </tbody>
                                                                        </table>
                                                                        <br>
                                                                        <button class=\"close-button\" onclick=\"hideOrder({$row['user_id']})\">Close</button>
                                                                        </div>
                                                                        </div>
                                                                        </div>
                                                
                                                                    </td>";
                                                                    echo "<td style=\"text-align: center;\">" . number_format($total_orders, 0, ",", ".") . "đ</td>"; // In ra tổng đơn hàng của user
                                                        }
                                                
                                                        echo "</tbody></table>";
                                                    } else {
                                                        echo "No users found.";
                                                    }

                                    // Đóng kết nối
                                    mysqli_close($conn);
                                ?>
                        </div>

                    </div>

                </div>

            </main>

        </div>

    <script>
    function showOrders(userId) {
    // Hiển thị nền mờ
    document.getElementById('overlay' + userId).style.display = 'block'; // Sử dụng userId để chọn overlay đúng
    
    // Ẩn tất cả các overlay khác trước khi hiển thị lại overlay mới
    var overlays = document.getElementsByClassName('overlay');
    for (var i = 0; i < overlays.length; i++) {
        if (overlays[i].id !== 'overlay' + userId) {
            overlays[i].style.display = 'none';
        }
    }
}


function hideOrder(userId) {
    // Ẩn overlay của người dùng đó
    document.getElementById('overlay' + userId).style.display = 'none';
}


    function viewOrder(orderId) {
        // Hiển thị overlay tương ứng với orderId
        var overlayId = "overlay" + orderId;
        document.getElementById(overlayId).style.display = 'block';
    }

    function hideOrderDetails(orderId) {
        // Ẩn overlay tương ứng với orderId
        var overlayId = "overlay" + orderId;
        document.getElementById(overlayId).style.display = 'none';
    }


    function showBankForm(orderId) {
            var overlayId = 'bankOverlay' + orderId;
            document.getElementById(overlayId).style.display = 'block';
        }

    function hideBankForm(orderId) {
        var overlayId = 'bankOverlay' + orderId;
        document.getElementById(overlayId).style.display = 'none';
    }

</script>


    
</body>

</html>