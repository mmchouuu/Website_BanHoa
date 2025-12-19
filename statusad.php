<?php
if (isset($_POST['lock'])) {
    $user_id = $_POST['user_id'];
    $sql = "UPDATE tbl_user SET status='locked' WHERE id='$user_id'";
    $conn->query($sql);
} elseif (isset($_POST['activate'])) {
    $user_id = $_POST['user_id'];
    $sql = "UPDATE tbl_user SET status='active' WHERE id='$user_id'";
    $conn->query($sql);
}
?>
