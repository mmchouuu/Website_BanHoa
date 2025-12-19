<?php 
    require_once 'db.php';
    require_once 'createdb.php';
    session_start();

   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="//netdna.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <title>Product</title>
</head>
<body>
    <?php 
    
    if(isset($_GET['page_layout'])) {
        switch($_GET['page_layout']){
            case 'search':
                require_once 'search-pro.php';
                break;
            case 'list-pro':
                require_once 'adminp.php';
                break;
            
            case 'add':
                require_once 'add.php';
                break;

            case 'delete':
                require_once 'delete.php';
                break;

            case 'edit':
                require_once 'edit.php';
                break;

            default:
                require_once 'adminp.php';
                break;
        }
    } else{
        require_once 'adminp.php';

    }
    ?>
</body>
</html>