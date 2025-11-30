<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require("extra_file.php");?>
    <title>Done</title>
</head>
<body>
    <?php
        require("connect.php");
        $email = $_POST["email"];
        $pass = $_POST["password"];
        $time_in = $_POST["time_in"];
        $time_out= $_POST["time_out"];
        $member = $_POST["amount"];
        $table = $_POST["table"];
        $today_date = date('d/m/y');

        $result = mysqli_query($connect, "SELECT * FROM tb_login WHERE login_date = '$today_date' and time_in = '$time_in' and time_out = '$time_out' and username = '$email'");
        $count = mysqli_num_rows($result);

        for ($i=0; $i < $count; $i++) { 
            $row = mysqli_fetch_object($result);

            if ($email === "{$row -> username}" && $pass === "{$row -> pass}" && $today_date === "{$row -> login_date}" 
            && $time_in === "{$row -> time_in}" && $time_out === "{$row -> time_out}" && $table === "{$row -> table_name}" && $member === "{$row -> amount}") {
                // echo "true";
                require("sentgmail2.php");
                echo    "<div class='text-center bg-primary text-white h1 mt-4 mx-auto p-2 rounded-pill w-75'>Thanks for your verifying</div>
                 <button type='button' class='backButton btn btn-dark ms-2 mt-4'>Go back</button>
                ";
            }
            else if ($email !== "{$row -> username}" || $pass !== "{$row -> pass}" || $today_date !== "{$row -> login_date}" 
            || $time_in !== "{$row -> time_in}" || $time_out !== "{$row -> time_out}" || $table !== "{$row -> table_name}" || $member !== "{$row -> amount}") {
                echo    "<div class='text-center bg-danger text-white h1 mt-4 mx-auto p-2 rounded-pill w-50'>No Information</div>
                 <button type='button' class='backButton btn btn-dark ms-2 mt-4'>Go back</button>
                ";
            }
        }
    ?>
<script>
    $(document).ready(function(){
        $(".backButton").click(function() {
            window.location.href = `lobby.php`;
        });
    });
</script>
</body>
</html>