<?php
    require("connect.php");
    $delete = mysqli_query($connect, "DELETE FROM tb_login");
    if ($delete) {
        echo "DELETED";
    }
?>