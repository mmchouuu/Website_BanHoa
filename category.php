<?php
// Kết nối đến cơ sở dữ liệu
require_once 'db.php';
require_once 'createdb.php';
require_once 'component.php';

// Truy vấn SQL để lấy danh sách danh mục
$sql = "SELECT * FROM tbl_category";
$result = mysqli_query($conn, $sql);
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h2>List of Categories</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Priority</th>
                        <th>Display</th>
                        <th>Edit</th>
                        <th>Delete</th>                
                    </tr>
                </thead>

                <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['cat_name']; ?></td>
                            
                            <td>
                                <a href="edit_category.php?id=<?php echo $row['id']; ?>">Edit</a>
                            </td>
                            <td>
                                <a onclick="return Del('<?php echo $row['cat_name']; ?>')" href="index.php?page_layout=delete&id=<?php echo $row['id']; ?>">Delete</a>
                            </td> 
                        </tr> 
                   <?php  } ?>            
                </tbody>
            </table>
            <a class="btn btn-primary" href="add_category.php">Add new</a>
        </div>
    </div>
</div>

<script>
    function Del(name){
        return confirm("Are you sure you want to delete the category " + name + " ?");
    }
</script>

