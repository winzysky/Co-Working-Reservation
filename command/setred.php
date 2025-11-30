<?php 
    // http://localhost/comproject/command/setred.php
    require("../connect.php");
    $red = "UPDATE tb_check SET color = 'red'";
    $result = mysqli_query($connect, $red);
    if ($result) {
        echo "SET ALL RED";
    }
?>