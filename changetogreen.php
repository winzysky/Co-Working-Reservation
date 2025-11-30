<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require("extra_file.php");?>
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php
    require("connect.php");

    // $email = $_POST["email"];
    // $pass = $_POST["password"];
    // $time_in = $_POST["time_in"];
    // $time_out = $_POST["time_out"];
    // $amount = $_POST["amount"];
    // $table = $_POST["table"];
    
    // date_default_timezone_set('Asia/Bangkok');
    // $currentDate = date('d/m/y');

    // $all = "SELECT * FROM tb_login";
    // $result = mysqli_query($connect, $all);
    // $count = mysqli_num_rows($result);

    // for ($i=0; $i < $count ; $i++) { 
    //     $row = mysqli_fetch_object($result);
    //     // var_dump($row);

    //     if ($pass === "{$row -> pass}" && $time_in === "{$row -> time_in}" && $time_out === "{$row -> time_out}") {
    //         mysqli_query($connect, "UPDATE tb_login SET color = '#45b538' WHERE primaryID = '{$row -> primaryID}'");
    //         echo "success";
    //     }
    // }

    $id = $_GET["id"];
    $changetogreen = mysqli_query($connect, "UPDATE tb_check SET color='#45b538' WHERE check_id = '$id'");
    if ($changetogreen) {
        echo "done";
    }
?>

<script>
    $(document).ready(function(){
        window.location.href = "admin.php";
    });
</script>

