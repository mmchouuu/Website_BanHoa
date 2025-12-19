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
                        <a href="adhome.php" class="active">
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
                        <div class="add">
                            <a href="addusers.php" class=""><button>Adding New Users</button></a>
                        </div>
                    </div>
                    <div>
                        <table width="100%" class="table-container">
                        <table>
    <thead>
        <tr>
            <th style="text-align: center;">Edit</th>
            <th style="text-align: center;">Name</th>
            <th style="text-align: center;">Username</th>
            <th style="text-align: center;">Email</th>
            <th style="text-align: center;">Password</th>
            <th style="text-align: center;">Birthday</th>
            <th style="text-align: center;">Phone</th>
            <th style="text-align: center;">Full_address</th>
            <th style="text-align: center;">Status</th>
        </tr>
    </thead>
    <tbody>
<?php
// Kết nối đến cơ sở dữ liệu
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Truy vấn để lấy dữ liệu từ bảng tbl_user
$sql = "SELECT * FROM tbl_user WHERE role != 1";
$result = $conn->query($sql);

// Kiểm tra kết quả của truy vấn và tạo bảng HTML
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td style='text-align: center;'><a href='edit_user.php?id=" . $row["id"] . "'>***</a></td>";
        echo "<td>" . $row["name"] . "</td>";
        echo "<td>" . $row["username"] . "</td>";
        echo "<td>" . $row["email"] . "</td>";
        echo "<td>" . $row["password"] . "</td>";
        echo "<td>" . $row["birthday"] . "</td>";
        echo "<td>" . $row["phone"] . "</td>";
        echo "<td>" . $row["full_address"] . "</td>";
        echo "<td>";
        if ($row["status"] == "active") {
            echo "<form method='POST'>";
            echo "<input type='hidden' name='user_id' value='" . $row['id'] . "'>";
            echo "<button type='submit' name='lock' class='btn btn-danger'>Lock</button>";
            echo "</form>";
        } else {
            echo "<form method='POST'>";
            echo "<input type='hidden' name='user_id' value='" . $row['id'] . "'>";
            echo "<button type='submit' name='activate' class='btn btn-success'>Active</button>";
            echo "</form>";
        }
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='9'>0 results</td></tr>";
}
$conn->close();
?>
</tbody>
</table>
                        </table>
                    </div>

                </div>

            </div>

        </main>

    </div>
</body>

</html>