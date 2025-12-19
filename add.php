<?php 
    if(isset($_POST['sbm'])){
        $prd_name = $_POST['prd_name'];
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $price = $_POST['price'];
        $description = $_POST['description'];
        $id_cat = $_POST['id_cat']; 
        // $id_ca = $_POST['id_ca']; 


        $prd_name = mysqli_real_escape_string($conn, $prd_name);
        $image = mysqli_real_escape_string($conn, $image);
        $price = mysqli_real_escape_string($conn, $price);
        $description = mysqli_real_escape_string($conn, $description);
        $id_cat = mysqli_real_escape_string($conn, $id_cat);

        // Thêm sản phẩm mới vào cơ sở dữ liệu
        $sql = "INSERT INTO productttb (prd_name, image, price, description, id_cat)
                VALUES ('$prd_name', '$image', $price, '$description', $id_cat)";
        $query = mysqli_query($conn, $sql);

        // Di chuyển file ảnh tải lên vào thư mục lưu trữ
        
        move_uploaded_file($image_tmp, $image);
       
        // Chuyển hướng về trang quản lý sản phẩm sau khi thêm thành công
        header('location: index_pro.php?page_layout=adminp');
    }
?>
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h2>Add products</h2>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="">Product's name</label>
                    <input type="text" name="prd_name" class="form-control" required>
                </div>


                <div class="form-group">
                    <label for="">Product images</label> <br>
                    <input type="file" name="image" accept="image/*" onchange="previewImage(event)" required>
                    <!-- Thêm thẻ img để hiển thị trước ảnh -->
                    <br>
                    <img id="preview" src="#" alt="Preview" style="width: 100px; margin-top: 10px;">
                </div>


                
                <div class="form-group">
                    <label for="">Product price</label>
                    <input type="number" name="price" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="">Product Description</label>
                    <input type="text" name="description" class="form-control" required>
                </div>

                <!-- Dropdown menu cho phân loại sản phẩm -->
                <div class="form-group">
                    <label for="">Category</label>
                    <select name="id_cat" class="form-control" required>
                        <option value="" selected disabled>Select Category</option>
                        <?php
                            // Truy vấn để lấy danh sách phân loại sản phẩm
                            $sql_category = "SELECT * FROM tbl_category";
                            $result_category = mysqli_query($conn, $sql_category);
                            while ($row_category = mysqli_fetch_assoc($result_category)) {
                                echo "<option value='".$row_category['id']."'>".$row_category['cat_name']."</option>";
                            }
                        ?>
                    </select>
                </div>

            <button name="sbm" class="btn btn-success mr-2" type="submit">Add</button>
            <button id="exitButton" class="btn btn-success" type="button">Exit</button>
            </form>

            <?php
            if(isset($_GET['exit'])) {
                header("Location: adminp.php");
                exit;
            }
            ?>
        </div>

<script>
    document.getElementById("exitButton").addEventListener("click", function() {
        window.location.href = "adminp.php";
    });
</script>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var preview = document.getElementById('preview');
            preview.src = reader.result;
            preview.style.display = 'block'; // Hiển thị hình ảnh khi đã tải lên
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
