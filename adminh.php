<?php
session_start();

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
    margin-top: 5px;
}

th, td {
    padding: 10px;
    border: 1px solid var(--color-dark);
    text-align: left;
    color: var(--text-grey);
}

th {
    background-color: var(--main-color);
    color: #fff;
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

.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); 
    z-index: 9999; 
    display: flex;
    justify-content: center;
    align-items: center;
}

.overlay-content {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 50%;
    max-width: 350px;
    margin-left: 43%;
    margin-top: 10%; 
    overflow-y: auto;
}

.overlay-table {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 80%;
    max-width: 900px;
    margin-left: 15%;
    margin-top: 3%; 
    overflow-y: auto; 
    max-height: 450px;  
}

.overlay-content table {
    border-collapse: collapse;
    width: 100%;
}

.overlay-content th,
.overlay-content td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}

.overlay-content th {
    background-color: #f2f2f2;
}

.overlay-content tr:nth-child(even) {
    background-color: #f2f2f2;
}


.overlay-content button {
    background-color: #ff0000; 
    color: #ffffff;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 10px;
}

.overlay-table button {
    background-color: #ff0000; 
    color: #ffffff;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 10px;
}

.overlay-table h3 {
    margin-top: 0;
}

.overlay-content h3 {
    margin-top: 0;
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

.view-button:hover {
    background-color: #B0B0B0; 
}

.custom-select {
    position: relative;
    display: inline-block;
    width: 138px; 
    height: 30px; 
    background-color: #f1f1f1;
    border-radius: 4px;
    overflow: hidden;
}

.custom-select select {
    width: 100%;
    height: 100%;
    padding: 5px 10px;
    background-color: transparent;
    border: none;
    outline: none;
    appearance: none; 
}

.custom-select::after {
    content: '\25BC'; 
    position: absolute;
    top: 0;
    right: 10px;
    padding: 5px;
    pointer-events: none;
}

.custom-select:hover {
    background-color: #ddd;
}

.delivered {
    color: #22BAA0; 
}

.cancelled {
    color: red; 
}

input[type="date"] {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s;
}

/* Hover state */
input[type="date"]:hover {
    border-color: #999;
}

/* Focus state */
input[type="date"]:focus {
    border-color: #22BAA0;
    box-shadow: 0 0 5px rgba(34, 186, 160, 0.5);
}

#status_option {
    width: 140px; /* Điều chỉnh chiều rộng theo nhu cầu */
}

#location_filter {
    width: 200px;
}

.browse {
    margin-bottom: 10px;
}

.browse select,
.browse input[type="text"],
.browse button {
    margin-top: 5px;
}

.browse div {
    margin-top: 10px;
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
                        <a href="adminh.php"  class="active">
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
                <div class="analytics">
                </div>
                <div class="records table-responsive">
                <div class="record-header">
                    <div class="add browse">
                        <span> Delivery Time: </span>
                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                            <label for="from_date">From:</label>
                            <input type="date" id="from_date" name="from_date">
                            <label for="to_date">To:</label>
                            <input type="date" id="to_date" name="to_date">
                            <button type="submit" name="submit">Save</button>
                        </form>
                    </div>

                    <div class="browse">
                        <select name="status_filter" id="status_filter" onchange="showLocationFilter()">
                            <option value="">Select</option>
                            <option value="location">Location</option>
                            <option value="status">Status</option>
                        </select>
                    </div>

                    <div class="browse add" id="location_filter" style="display: none;">
                    <form method="POST">
                        <select name="location_option" id="location_option" onchange="showInputLabel()">
                            <option value="">Select</option>
                            <option value="street">Street</option>
                            <option value="ward">Ward</option>
                            <option value="district">District</option>
                        </select>
                        <div>
                            <label class="browse" id="location_label" style="display: none;"></label>
                            <input type="text" name="location_input" id="location_input"  style="display: none;">
                            <button id="save_button" type="submit" name="filter-location" style="display: none;">Filter</button>
                        </div>
                    </form>
                </div>


                <div class="browse status add" id="status_options" style="display: none;">
                    <form method="POST">
                        <select name="status_option" id="status_option">
                            <option value="">Select Status</option>
                            <option value="Chưa xác nhận">Chưa xác nhận</option>
                            <option value="Đã xác nhận">Đã xác nhận</option>
                            <option value="Đã giao">Đã giao</option>
                            <option value="Hủy đơn">Hủy đơn</option>
                        </select>
                        <button type="submit" name="submit_status">Filter</button>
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

                        // Kiểm tra nếu form được gửi đi và người dùng đã chọn ngày From và To hoặc Status hoặc Location
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            // Bắt đầu câu truy vấn SQL với điều kiện cơ bản
                            $sql = "SELECT o.id AS order_id, u.name AS user_name, u.phone AS user_phone, o.total, 
                                    a.address AS user_address, a.street AS user_street, a.ward AS user_ward, a.district AS user_district,
                                    o.status AS order_status, o.payment_method AS payment_method, o.delivery_date, o.order_date, o.order_code
                                    FROM tbl_order o
                                    JOIN tbl_user u ON o.user_id = u.id
                                    JOIN tbl_address a ON o.address_id = a.address_id
                                    WHERE 1 = 1";
                        
                            // Kiểm tra nếu người dùng đã chọn ngày From và To
                            if (isset($_POST['from_date']) && isset($_POST['to_date']) && !empty($_POST['from_date']) && !empty($_POST['to_date'])) {
                                $from_date = date('Y-m-d', strtotime($_POST['from_date']));
                                $to_date = date('Y-m-d', strtotime($_POST['to_date']));
                        
                                // Thêm điều kiện vào câu truy vấn SQL để lọc đơn hàng theo thời gian
                                $sql .= " AND DATE(o.delivery_date) BETWEEN '$from_date' AND '$to_date'";
                            }
                        
                            // Kiểm tra nếu người dùng đã chọn Status và chọn 1 trong 4 option
                            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_status'])) {
                                if (isset($_POST['status_option']) && $_POST['status_option'] != "") {
                                    $status_option = $_POST['status_option'];
                            
                                    // Thêm điều kiện vào câu truy vấn SQL để lọc đơn hàng theo status
                                    $sql .= " AND o.status = '$status_option'";
                                }
                            }
                            
                        
                            // Kiểm tra nếu người dùng đã chọn Location và chọn 1 trong 3 option
                            if (isset($_POST['location_option']) && $_POST['location_option'] != "" && isset($_POST['location_input']) && $_POST['location_input'] != "") {
                                $location_option = $_POST['location_option'];
                                $location_input = $_POST['location_input'];
                        
                                // Thêm điều kiện vào câu truy vấn SQL để lọc đơn hàng theo địa chỉ
                                // Dựa vào option đã chọn
                                switch ($location_option) {
                                    case "district":
                                        $sql .= " AND a.district = '$location_input'";
                                        break;
                                    case "ward":
                                        $sql .= " AND a.ward = '$location_input'";
                                        break;
                                    case "street":
                                        // Thực hiện JOIN để kết hợp thông tin từ bảng tbl_order và tbl_address
                                        $sql .= " AND a.street = '$location_input'";
                                        break;
                                    default:
                                        // Nếu không có option nào khớp, không thêm điều kiện vào câu truy vấn
                                        break;
                                }
                            }
                        } else {
                            // Nếu không có yêu cầu POST, truy vấn tất cả các đơn hàng
                            $sql = "SELECT o.id AS order_id, u.name AS user_name, u.phone AS user_phone, o.total, 
                                    a.address AS user_address, a.street AS user_street, a.ward AS user_ward, a.district AS user_district,
                                    o.status AS order_status, o.payment_method AS payment_method, o.delivery_date, o.order_date, o.order_code
                                    FROM tbl_order o
                                    JOIN tbl_user u ON o.user_id = u.id
                                    JOIN tbl_address a ON o.address_id = a.address_id";
                        }
                        


                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {

                                // Biến đếm số thứ tự của đơn hàng
                                $order_number = 1;

                            // In ra tiêu đề của bảng
                            echo "<thead>
                                <tr>
                                    <th style=\"text-align: center;\">Order Code</th>
                                    <th style=\"text-align: center;\">Order Time</th>
                                    <th style=\"text-align: center;\">Total</th>
                                    <th style=\"text-align: center;\">Payment Method</th>
                                    <th style=\"text-align: center;\">Action</th>
                                    <th style=\"text-align: center;\">Delivery Time</th>
                                    <th style=\"text-align: center;\">Status</th>
                                </tr>
                            </thead>
                            <tbody>";

                            // In ra thông tin của từng đơn hàng
                            while ($row = mysqli_fetch_assoc($result)) {
                                // In ra thông tin của đơn hàng và tăng giá trị của biến đếm
                                echo "<tr>
                                        <td style=\"text-align: center;\">{$row['order_code']}</td>
                                        <td style=\"text-align: center;\">{$row['order_date']}</td>
                                        <td style=\"text-align: center;\">" . number_format($row['total'], 0, ",", ".") . "đ</td>
                                        <td style=\"text-align: center;\">";

                                        
                                        $order_number++;

                                // Kiểm tra phương thức thanh toán
                                if ($row['payment_method'] == 0) {
                                    echo "<button class=\"bank-button\">Cash</button>";
                                } elseif ($row['payment_method'] == 1) {
                                    // Lấy thông tin tài khoản ngân hàng từ cơ sở dữ liệu
                                    $orderId = $row['order_id'];
                                    $bankInfoSql = "SELECT bank_name, account_number FROM tbl_payment WHERE order_id = $orderId";
                                    $bankInfoResult = mysqli_query($conn, $bankInfoSql);

                                    if (mysqli_num_rows($bankInfoResult) > 0) {
                                        $bankInfo = mysqli_fetch_assoc($bankInfoResult);
                                        $bankName = $bankInfo['bank_name'];
                                        $accountNumber = $bankInfo['account_number'];
                                    } else {
                                        // Nếu không tìm thấy thông tin tài khoản ngân hàng
                                        $bankName = "N/A";
                                        $accountNumber = "N/A";
                                        echo "<script>alert('Bank account information does not exist.');</script>";
                                    }

                                    echo "<button class=\"bank-button\" onclick=\"showBankForm({$row['order_id']})\">Bank</button>

                                            <div id=\"bankOverlay{$row['order_id']}\" class=\"overlay\" style=\"display: none;\">
                                                <div class=\"overlay-content\">
                                                    <h3 style=\"text-align: center; color:#22BAA0;\">Bank Information</h3>
                                                    <br>
                                                    <p style=\"text-align: left;\"><strong>Bank Name: <input type=\"text\" value=\"{$bankName}\" class=\"input-style\"/></strong></p>
                                                    <p style=\"text-align: left;\"><strong>Account Number: <input type=\"text\" value=\"{$accountNumber}\" class=\"input-style\"/></strong></p>
                                                    <button onclick=\"hideBankForm({$row['order_id']})\">Close</button>
                                                </div>
                                            </div>";
                                } else {
                                    echo "Unknown";
                                }

                                echo "</td>
                                        <td style=\"text-align: center;\">
                                            <button class=\"view-button\" onclick=\"showCategoryForm({$row['order_id']})\">View</button>
                                            <div id=\"overlay{$row['order_id']}\" class=\"overlay\" style=\"display: none;\">
                                                <div class=\"overlay-table\">
                                                    <h3 style=\"text-align: center; color:#22BAA0;\">Your Order</h3>
                                                    <div>Code Orders: {$row['order_code']}
                                                    <br> Time: {$row['order_date']}</div>
                                                    <br><div style=\"text-align: left;\"> Name: {$row['user_name']}
                                                    <br> Phone: {$row['user_phone']}
                                                    <br> Address: {$row['user_address']}, {$row['user_street']}, {$row['user_ward']}, {$row['user_district']}
                                                    <br> Payment Method: ";
                                                        if ($row['payment_method'] == 0) {
                                                            echo "Cash Payment";
                                                        } elseif ($row['payment_method'] == 1) {
                                                            echo "Bank Payment";
                                                        }

                                                    echo " </div>
                                                    <br>
                                                    <table>
                                                        <thead>
                                                            <tr>
                                                                <th>STT</th>
                                                                <th style=\"text-align: center;\">Image</th>
                                                                <th style=\"text-align: center;\">Name</th>
                                                                <th style=\"text-align: center;\">Quantity</th>
                                                                <th style=\"text-align: center;\">Price</th>
                                                                <th style=\"text-align: center;\">Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>";

                                // Truy vấn để lấy thông tin sản phẩm của đơn hàng từ bảng tbl_order_detail
                                $order_id = $row['order_id'];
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

                                        // Hiển thị thông tin sản phẩm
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
                                        <button onclick=\"hideCategoryForm({$row['order_id']})\">Close</button>
                                    </div>
                                </div>
                            </td>";
                            echo "<td style=\"text-align: center;\">";

                            if ($row['delivery_date'] === null) {
                                // Nếu delivery_date là null, hiển thị ô nhập liệu
                                echo "<input type=\"date\" id=\"deliveryDate{$row['order_id']}\" onchange=\"updateDeliveryDate({$row['order_id']}, this.value)\">";
                            } else {
                                // Nếu delivery_date đã có dữ liệu, hiển thị ngày
                                echo $row['delivery_date'];
                            }

                            echo "</td>";



                            echo "<td style=\"text-align: center;\">";

                        if ($row['order_status'] == "Đã giao") {
                            echo "<span id=\"statusText{$row['order_id']}\" class=\"delivered\">{$row['order_status']}</span>";
                        } elseif ($row['order_status'] == "Hủy đơn") {
                            echo "<span id=\"statusText{$row['order_id']}\" class=\"cancelled\">{$row['order_status']}</span>";
                        } else {
                            echo "<div class=\"custom-select\">
                                    <select onchange=\"updateStatus({$row['order_id']}, this.value)\">
                                        <option value=\"Chưa xác nhận\"" . ($row['order_status'] == 'Chưa xác nhận' ? ' selected' : '') . ">Chưa xác nhận</option>
                                        <option value=\"Đã xác nhận\"" . ($row['order_status'] == 'Đã xác nhận' ? ' selected' : '') . ">Đã xác nhận</option>
                                        <option value=\"Đã giao\"" . ($row['order_status'] == 'Đã giao' ? ' selected' : '') . ">Đã giao</option>
                                        <option value=\"Hủy đơn\"" . ($row['order_status'] == 'Hủy đơn' ? ' selected' : '') . ">Hủy đơn</option>
                                    </select>
                                </div>";
                        }

                        echo "</td>";

                            

                                
                            }

                            echo "</tbody></table>";
                        } else {
                            echo "No orders found.";
                        }

                        // Đóng kết nối
                        mysqli_close($conn);
                        ?>
                    </table>

                    </div>


                </div>

            </div>
        </main>
    </div>
<script>
    
    function showBankForm(orderId) {
            var overlayId = 'bankOverlay' + orderId;
            document.getElementById(overlayId).style.display = 'block';
        }

    function hideBankForm(orderId) {
        var overlayId = 'bankOverlay' + orderId;
        document.getElementById(overlayId).style.display = 'none';
    }

    function showCategoryForm(orderId) {
        var overlayId = "overlay" + orderId;
        document.getElementById(overlayId).style.display = "block";
    }

    function hideCategoryForm(orderId) {
        var overlayId = "overlay" + orderId;
        document.getElementById(overlayId).style.display = "none";
    }

    function updateStatus(order_id, new_status) {
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            console.log(this.responseText);
        }
    };

    xhttp.open("POST", "update_order_status.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("order_id=" + order_id + "&new_status=" + new_status);
}

function updateDeliveryDate(order_id, new_date) {
    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            console.log(this.responseText);
        }
    };

    xhttp.open("POST", "update_delivery_date.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhttp.send("order_id=" + order_id + "&new_date=" + new_date);
}

document.getElementById("status_filter").addEventListener("change", function () {
        var status_options = document.getElementById("status_options");
        if (this.value === "status") {
            status_options.style.display = "block";
        } else {
            status_options.style.display = "none";
        }
    });

    function showLocationFilter() {
        var selectBox = document.getElementById("status_filter");
        var selectedValue = selectBox.options[selectBox.selectedIndex].value;
        var locationFilterDiv = document.getElementById("location_filter");

        if (selectedValue === "location") {
            locationFilterDiv.style.display = "block";
        } else {
            locationFilterDiv.style.display = "none";
        }
    }

    // Hiển thị hoặc ẩn input khi người dùng chọn tùy chọn của Location Filter
    document.getElementById("location_option").addEventListener("change", function() {
        var inputBox = document.getElementById("location_input");
        var selectedValue = this.options[this.selectedIndex].value;

        if (selectedValue !== "") {
            inputBox.style.display = "block";
        } else {
            inputBox.style.display = "none";
        }
    });

    function showInputLabel() {
        var selectBox = document.getElementById("location_option");
        var selectedValue = selectBox.options[selectBox.selectedIndex].value;
        var label = document.getElementById("location_label");
        var inputBox = document.getElementById("location_input");

        if (selectedValue !== "") {
            // Hiển thị nhãn và input
            label.style.display = "block";
            inputBox.style.display = "block";

            // Thiết lập nội dung của nhãn tương ứng
            if (selectedValue === "street") {
                label.innerText = "Street:";
            } else if (selectedValue === "ward") {
                label.innerText = "Ward:";
            } else if (selectedValue === "district") {
                label.innerText = "District:";
            }
        } else {
            // Ẩn nhãn và input nếu không có tùy chọn được chọn
            label.style.display = "none";
            inputBox.style.display = "none";
        }
    }

    // Hiển thị hoặc ẩn nút "Save" khi người dùng chọn tùy chọn của Location Filter
document.getElementById("location_option").addEventListener("change", function() {
    var button = document.querySelector("#location_filter button");
    var selectedValue = this.value;

    if (selectedValue !== "") {
        button.style.display = "block";
    } else {
        button.style.display = "none";
    }
});

</script>




                                        


</body>

</html>