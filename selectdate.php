<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Table</title>
    <!-- BS, Jquery, Fontawesome, Swal2 -->
    <?php require("extra_file.php");?>
</head>
<body>

    <?php
        $table = $_POST["table"];

        echo    "<form action='checktable.php' method='POST' class='d-flex justify-content-center align-items-center mt-2 me-3'>
                        <div class='d-inline btn btn-danger text-white pe-none p-1'>Select Date</div>
                        <input type='hidden' name='table' value='{$table}'>
                        <input type='date' class='mx-4' name='date'>
                        <input type='submit' value='submit' class='btn btn-primary'></input>
                </form>";
        
    ?>
    <div style='margin-left: 14%;' class="fw-bold h4 mt-2 w-50"><?php echo "Table {$table} :"?></div>
</body>
</html>