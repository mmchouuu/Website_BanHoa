<?php 
    $id = $_GET["id"];
    $sql_up ="SELECT * FROM productttb where prd_id = $id";
    $query_up = mysqli_query($conn, $sql_up);
    $row_up = mysqli_fetch_assoc($query_up);

    if(isset($_POST['sbm'])){
        $prd_name = $_POST['prd_name'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        // $id_ca = $_POST['category'];
        $id_cat = $_POST['id_cat'];

    
        $prd_name = mysqli_real_escape_string($conn, $prd_name);
        $image = mysqli_real_escape_string($conn, $image);
        $price = mysqli_real_escape_string($conn, $price);
        $description = mysqli_real_escape_string($conn, $description);
        $id_cat = mysqli_real_escape_string($conn, $id_cat);
        // Kiểm tra xem người dùng đã chọn hình ảnh mới hay không
        if($_FILES['image']['name'] != ''){
            // Nếu có hình ảnh mới được chọn, thực hiện upload và lưu tên file
            $image = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            move_uploaded_file($image_tmp, $image);
            
            // Cập nhật lại giá trị của thuộc tính src của thẻ img trên form
            $row_up['image'] = $image;
        } else {
            // Nếu không có hình ảnh mới, giữ nguyên tên ảnh cũ
            $image = $row_up['image'];
        }
    
        // Cập nhật thông tin sản phẩm trong cơ sở dữ liệu
        // $sql = "UPDATE productttb SET prd_name='$prd_name', image='$image', price=$price, description='$description', id_ca=$id_ca WHERE prd_id=$id";
        $sql = "UPDATE productttb SET prd_name='$prd_name', image='$image', price=$price, description='$description', id_cat=$id_cat WHERE prd_id=$id";
        $query = mysqli_query($conn, $sql);
        
        // Chuyển hướng về trang quản lý sản phẩm sau khi cập nhật thành công
        header('location: index_pro.php?page_layout=adminp');
    }
?>
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h2>Product editing</h2>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="">Product's name</label>
                    <input type="text" name="prd_name" class="form-control" required value="<?php echo $row_up['prd_name']; ?>">
                </div>

               

                <div class="form-group">
                    <label for="">Product images</label> <br>
                    <img id="preview-image" style="width: 100px;" src="<?php echo isset($image) ? $image : $row_up['image']; ?>">
                    <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
                </div>



                <div class="form-group">
                    <label for="">Product price</label>
                    <input type="number" name="price" class="form-control" required value="<?php echo $row_up['price']; ?>">
                </div>

                <div class="form-group">
                    <label for="">Product Description</label>
                    <input type="text" name="description" class="form-control" required value="<?php echo $row_up['description']; ?>">
                </div>

                
                <!-- Dropdown menu cho phân loại sản phẩm -->
                <div class="form-group">
                    <label for="">Category</label>
                    <!-- <select name="category" class="form-control" required> -->
                    <select name="id_cat" class="form-control" required>

                        <option value="" selected disabled>Select Category</option>
                        <?php
                            // Truy vấn để lấy danh sách phân loại sản phẩm
                            // $sql_category = "SELECT * FROM categorytb";
                            $sql_category = "SELECT * FROM tbl_category";

                            $result_category = mysqli_query($conn, $sql_category);
                            while ($row_category = mysqli_fetch_assoc($result_category)) {
                                // $selected = ($row_category['id'] == $row_up['id_ca']) ? 'selected' : '';
                                $selected = ($row_category['id'] == $row_up['id_cat']) ? 'selected' : '';

                                // echo "<option value='".$row_category['id']."' $selected>".$row_category['ca_name']."</option>";
                                echo "<option value='".$row_category['id']."' $selected>".$row_category['cat_name']."</option>";


                            }
                        ?>
                    </select>
                </div>

                <button name="sbm" class="btn btn-success" type="submit">Edit</button>
                <button name="sbm" class="btn btn-success" type="submit">Exit</button>
            </form>
        </div>
    </div>
</div>
<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var preview = document.getElementById('preview-image');
            preview.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>