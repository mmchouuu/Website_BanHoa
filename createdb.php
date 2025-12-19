<?php
class createdb {
    public $servername;
    public $username;
    public $password;
    public $dbname;
    public $tablename;
    public $con;

    // class constructor
    public function __construct(
        $dbname = "Newdb",
        $tablename = "Productdb",
        $servername = "localhost",
        $username = "root",
        $password = ""
    ) {
        $this->dbname = $dbname;
        $this->tablename = $tablename;
        $this->servername = $servername;
        $this->username = $username;
        $this->password = $password;

        // create connection
        $this->con = mysqli_connect($servername, $username, $password);

        // check connection
        if(!$this->con) {
            die("Connection failed:".mysqli_connect_error());
        }

        // query
        $sql = "CREATE DATABASE IF NOT EXISTS $dbname";

        // execute query
        if(mysqli_query($this->con, $sql)) {
            $this->con = mysqli_connect($servername, $username, $password, $dbname);

            // sql to create new table 
            $sql = "CREATE TABLE IF NOT EXISTS $tablename (
                prd_id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
                prd_name VARCHAR(255) NOT NULL,
                price FLOAT,
                image VARCHAR(255),
                description VARCHAR(255)
            )";
            if(!mysqli_query($this->con, $sql)) {
                echo "Error creating table:".mysqli_error($this->con);
            }
        } else {
            return false;
        }
    }
    
    // get product from the database
    public function getData() {
        $sql = "SELECT * FROM $this->tablename";

        $result = mysqli_query($this->con, $sql);

        if(mysqli_num_rows($result) > 0) {
            return $result;
        } 
    }


    // get product from the database
    public function getDataSold() {
        $sql = "SELECT * FROM $this->tablename WHERE total_quantity_sold >= 33";

        $result = mysqli_query($this->con, $sql);

        if(mysqli_num_rows($result) > 0) {
            return $result;
        } 
    }
    

    // get product with limit for pagination
    public function getDataWithLimit($start_index, $limit) {
        $sql = "SELECT * FROM $this->tablename LIMIT $start_index, $limit";
        $result = mysqli_query($this->con, $sql);
        return $result;
    }

    // get total number of rows
    public function getNumRows() {
        $sql = "SELECT COUNT(*) as total FROM $this->tablename";
        $result = mysqli_query($this->con, $sql);
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }

    // Trong lớp createdb
        public function getFiveStarProductIds() {
            $ids = [28, 23, 2, 3, 4, 6, 7, 11];
            return $ids;
        }

    // Phương thức để lấy thông tin sản phẩm dựa trên id
    public function getProduct($product_id) {
        // Thực hiện truy vấn SQL để lấy thông tin sản phẩm từ cơ sở dữ liệu
        // Ở đây, bạn sẽ thay thế câu lệnh SQL và kết nối cơ sở dữ liệu thực tế
        $query = "SELECT * FROM Productttb WHERE prd_id = '$product_id'";
        $result = mysqli_query($this->con, $query);
        // Kiểm tra kết quả trả về
        if ($result && mysqli_num_rows($result) > 0) {
            // Lấy thông tin sản phẩm từ kết quả truy vấn
            $row = mysqli_fetch_assoc($result);
            // Trả về mảng chứa thông tin của sản phẩm
            return $row;
        } else {
            // Trong trường hợp không tìm thấy sản phẩm, bạn có thể xử lý tùy ý,
            // ở đây tôi trả về một mảng rỗng
            return array();
        }
    }

    public function getall_pro(){
        $sql ="SELECT * FROM productttb ORDER BY prd_id DESC LIMIT 8";
        $result = mysqli_query($this->con, $sql);
        $rows = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            mysqli_free_result($result);
        }
        return $rows;
    }


    public function searchData($search_content) {
        $sql = "SELECT * FROM Productttb WHERE (prd_name LIKE '%$search_content%' OR description LIKE '%$search_content%') AND status != 'hidden'";
        $result = mysqli_query($this->con, $sql);
        return $result;
    }


    // Trong lớp createdb
public function filterByCategory($category_id) {
    // Thực hiện truy vấn SQL để lọc sản phẩm theo danh mục từ cơ sở dữ liệu
    // Thay thế câu lệnh SQL và kết nối cơ sở dữ liệu thực tế
    $query = "SELECT * FROM Productttb WHERE id_cat = '$category_id' AND status != 'hidden'";
    $result = mysqli_query($this->con, $query);
    // Kiểm tra kết quả trả về
    if ($result && mysqli_num_rows($result) > 0) {
        // Lặp qua các sản phẩm và đưa chúng vào một mảng
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
        // Trả về mảng chứa các sản phẩm đã lọc
        return $products;
    } else {
        // Trong trường hợp không có sản phẩm nào trong danh mục, trả về một mảng rỗng
        return array();
    }
}


public function filterByPrice($min_price, $max_price) {
    // Chuyển các giá trị giá nhập vào thành số thực để tránh lỗ hổng bảo mật SQL injection
    $min_price = (float) $min_price;
    $max_price = (float) $max_price;
    
    // Thực hiện truy vấn SQL để lọc sản phẩm theo giá từ cơ sở dữ liệu
    $query = "SELECT * FROM Productttb WHERE price BETWEEN $min_price AND $max_price AND status != 'hidden'";
    $result = mysqli_query($this->con, $query);
    
    // Kiểm tra kết quả trả về
    if ($result && mysqli_num_rows($result) > 0) {
        // Lặp qua các sản phẩm và đưa chúng vào một mảng
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
        // Trả về mảng chứa các sản phẩm đã lọc
        return $products;
    } else {
        // Trong trường hợp không có sản phẩm nào trong khoảng giá, trả về một mảng rỗng
        return [];
    }
}

// Trong lớp createdb, thêm phương thức searchDataWithPagination
public function searchDataWithPagination($search_content, $start_index, $results_per_page) {
    // Chuẩn bị truy vấn SQL với phân trang
    $sql = "SELECT * FROM Productttb WHERE (prd_name LIKE '%$search_content%' OR description LIKE '%$search_content%') AND status != 'hidden' LIMIT $start_index, $results_per_page";
    
    // Thực thi truy vấn và trả về kết quả
    $result = $this->con->query($sql);
    return $result;
}

public function filterProducts($search_content, $category_id, $min_price, $max_price, $page = 1, $results_per_page = 10) {
    // Chuyển các giá trị giá nhập vào thành số thực để tránh lỗ hổng bảo mật SQL injection
    $min_price = (float) $min_price;
    $max_price = (float) $max_price;
    
    // Xây dựng truy vấn SQL dựa trên các thông tin đầu vào
    $sql = "SELECT * FROM Productttb WHERE status != 'hidden'";

    // Thêm điều kiện tìm kiếm nếu có
    if (!empty($search_content)) {
        $sql .= " AND (prd_name LIKE '%$search_content%' OR description LIKE '%$search_content%')";
    }

    // Thêm điều kiện lọc theo danh mục nếu có
    if (!empty($category_id)) {
        $sql .= " AND id_cat = '$category_id'";
    }

    // Thêm điều kiện lọc theo giá nếu có
    if (!empty($min_price) && !empty($max_price)) {
        $sql .= " AND price BETWEEN $min_price AND $max_price";
    }

    // Tính toán vị trí bắt đầu của sản phẩm trên trang
    $offset = ($page - 1) * $results_per_page;

    // Thêm điều kiện phân trang vào truy vấn SQL
    $sql .= " LIMIT $results_per_page OFFSET $offset";

    // Thực hiện truy vấn SQL
    $result = mysqli_query($this->con, $sql);

    // Kiểm tra kết quả trả về
    if ($result && mysqli_num_rows($result) > 0) {
        // Lặp qua các sản phẩm và đưa chúng vào một mảng
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
        // Trả về mảng chứa các sản phẩm đã lọc
        return $products;
    } else {
        // Trong trường hợp không có sản phẩm nào phù hợp, trả về một mảng rỗng
        return [];
    }
}



public function filterAndPaginateProducts($search_content, $category_id, $min_price, $max_price, $start_index, $results_per_page) {
    // Chuyển các giá trị giá nhập vào thành số thực để tránh lỗ hổng bảo mật SQL injection
    $min_price = (float) $min_price;
    $max_price = (float) $max_price;
    
    // Xây dựng truy vấn SQL dựa trên các thông tin đầu vào
    $sql = "SELECT * FROM Productttb WHERE status != 'hidden'";

    // Thêm điều kiện tìm kiếm nếu có
    if (!empty($search_content)) {
        $sql .= " AND (prd_name LIKE '%$search_content%' OR description LIKE '%$search_content%')";
    }

    // Thêm điều kiện lọc theo danh mục nếu có
    if (!empty($category_id)) {
        $sql .= " AND id_cat = '$category_id'";
    }

    // Thêm điều kiện lọc theo giá nếu có
    if (!empty($min_price) && !empty($max_price)) {
        $sql .= " AND price BETWEEN $min_price AND $max_price";
    }

    // Thêm giới hạn và offset cho phân trang
    $sql .= " LIMIT $start_index, $results_per_page";

    // Thực hiện truy vấn SQL
    $result = mysqli_query($this->con, $sql);

    // Kiểm tra kết quả trả về
    if ($result && mysqli_num_rows($result) > 0) {
        // Lặp qua các sản phẩm và đưa chúng vào một mảng
        $products = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
        // Trả về mảng chứa các sản phẩm đã lọc
        return $products;
    } else {
        // Trong trường hợp không có sản phẩm nào phù hợp, trả về một mảng rỗng
        return [];
    }
}


public function getTotalFilteredRows($search_content, $category_id, $min_price, $max_price) {
    // Chuyển các giá trị giá nhập vào thành số thực để tránh lỗ hổng bảo mật SQL injection
    $min_price = (float) $min_price;
    $max_price = (float) $max_price;
    
    // Xây dựng truy vấn SQL dựa trên các thông tin đầu vào
    $sql = "SELECT COUNT(*) as total FROM Productttb WHERE status != 'hidden'";

    // Thêm điều kiện tìm kiếm nếu có
    if (!empty($search_content)) {
        $sql .= " AND (prd_name LIKE '%$search_content%' OR description LIKE '%$search_content%')";
    }

    // Thêm điều kiện lọc theo danh mục nếu có
    if (!empty($category_id)) {
        $sql .= " AND id_cat = '$category_id'";
    }

    // Thêm điều kiện lọc theo giá nếu có
    if (!empty($min_price) && !empty($max_price)) {
        $sql .= " AND price BETWEEN $min_price AND $max_price";
    }

    // Thực hiện truy vấn SQL
    $result = mysqli_query($this->con, $sql);
    $row = mysqli_fetch_assoc($result);

    // Trả về tổng số hàng đã lọc
    return $row['total'];
}




}
?>
