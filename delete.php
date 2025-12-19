
    <!-- $id = $_GET['id'];
    $sql = "DELETE FROM products WHERE prd_id = $id";
    $result = mysqli_query($connect, $sql);
    header('location: index.php?page_layout=list-pro'); -->

    <?php 
    

    // if(isset($_GET['id'])) {
    //     // Lấy id từ GET request
    //     $id = $_GET['id'];

    //     // Bảo mật với dữ liệu đầu vào
    //     // $id = mysqli_real_escape_string($connect, $id);

    //     // Thực hiện truy vấn xóa
    //     $sql = "DELETE FROM productttb WHERE prd_id = $id";
    //     $result = mysqli_query($conn, $sql);

    //     // Kiểm tra kết quả của truy vấn
    //     if($result) {
    //         // Truy vấn thành công, chuyển hướng về trang danh sách sản phẩm
    //         header('Location: index.php?page_layout=adminp');
    //         exit; // Dừng script sau khi chuyển hướng
    //     } else {
    //         // Xử lý lỗi nếu truy vấn thất bại
    //         echo "Xóa sản phẩm không thành công.";
    //     }
    // } else {
    //     // Xử lý lỗi nếu không tìm thấy id trong GET request
    //     echo "Không tìm thấy id sản phẩm.";
    // }


    // Kiểm tra xem id được truyền từ GET request hay không
    if(isset($_GET['id'])) {
        // Lấy id từ GET request
        $id = $_GET['id'];

        // Thực hiện truy vấn để kiểm tra xem có bất kỳ prd_id nào từ bảng productttb trùng với bất kỳ product_id nào trong bảng tbl_order_detail không
        $sql = "SELECT pd.prd_id 
                             FROM productttb pd 
                             INNER JOIN tbl_order_detail od ON pd.prd_id = od.product_id 
                             WHERE pd.prd_id = $id";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0) {
            // Nếu có sản phẩm có đơn hàng mua, cập nhật trạng thái của sản phẩm thành 'ẩn'
            $sql = "UPDATE productttb SET status = 'hidden' WHERE prd_id = $id";
            $result = mysqli_query($conn, $sql);
          
           
            // Kiểm tra kết quả của truy vấn cập nhật
            if($result) {
                // Truy vấn thành công, chuyển hướng về trang danh sách sản phẩm
                header('Location: index_pro.php?page_layout=adminp');
                exit; // Dừng script sau khi chuyển hướng
            } else {
                // Xử lý lỗi nếu truy vấn cập nhật thất bại
                echo "Cập nhật trạng thái sản phẩm không thành công.";
            }
        } else {
            // Nếu không có sản phẩm nào có đơn hàng mua, thực hiện truy vấn xóa sản phẩm
            $sql= "DELETE FROM productttb WHERE prd_id = $id";
            $result = mysqli_query($conn, $sql);

            // Kiểm tra kết quả của truy vấn xóa
            if($result) {
                // Truy vấn thành công, chuyển hướng về trang danh sách sản phẩm
                header('Location: index_pro.php?page_layout=adminp');
                exit; // Dừng script sau khi chuyển hướng
            } else {
                // Xử lý lỗi nếu truy vấn xóa thất bại
                echo "Xóa sản phẩm không thành công.";
            }
        }
    } else {
        // Xử lý lỗi nếu không tìm thấy id trong GET request
        echo "Không tìm thấy id sản phẩm.";
    }
?>




