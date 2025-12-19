<?php 
    $sql = "SELECT * FROM productttb ";
    $result = mysqli_query($conn,$sql);
?>
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h2>List of products</h2>
        </div>
        <div class="card-body">
            <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Product's name</th>
                        <th>Product images</th>
                        <th>Product price</th>
                        <th>Product Description</th>
                        <th>Edit</th>
                        <th>Delete</th>                
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($result)){?>
                        <tr>
                    <td><?php echo $i++ ?></td>
                    <td><?php echo $row['prd_name']; ?></td>
                    <td>
                        <img style="width: 100px;" src="assets/images/product<?php echo $row['image']; ?>">
                    </td>
                    <td><?php echo $row['price']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td>
                        <a href="index_pro.php?page_layout=edit&id=<?php echo $row['prd_id']; ?>">Edit</a>
                    </td>
                    <td>
                        <a onclick="return Del('<?php echo $row['prd_name'] ?>')" href="index_pro.php?page_layout=delete&id=<?php echo $row['prd_id']; ?>">Delete</a>
                    </td> 
                        </tr> 
                   <?php  } ?>            
                </tbody>
            </table>
            <a class="btn btn-primary" href="index_pro.php?page_layout=add">Add new</a>
        </div>
    </div>

</div>

<script>
    function Del(name){
        return confirm("Are you sure you want to delete the product " + name + " ?");
    }
</script>