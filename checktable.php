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
        $date = $_POST["date"];
        
        $newdate = date('d/m/y', strtotime($date));
        // echo $newdate . "<br>";

        echo    "
                    <form action='checktable.php' method='POST' class='d-flex justify-content-center align-items-center mt-2'>
                        <div class='d-inline btn btn-danger text-white pe-none p-1'>Select Date</div>
                        <input type='hidden' name='table' value='{$table}'>
                        <input type='date' class='mx-4' name='date'>
                        <input type='submit' value='submit' class='btn btn-primary'></input>
                    </form>
                ";
    ?>
                <div style='margin-left: 14%;' class="fw-bold h4 mt-2 w-50"><?php echo "Table {$table} : {$newdate}"?></div>
                <table class='table table-striped table-bordered w-75 mx-auto mt-1'>
                    <thead>
                        <tr>
                            <th scope='col' class='text-center w-50 fs-4'>Time</th>
                            <th scope='col' class='text-center w-50 fs-4'>Status</th>
                        </tr>
                    </thead>
                    <tbody>

    <!-- table -->
    <?php
        require("connect.php");
        $sql = "SELECT * FROM tb_check WHERE 
                                        check_table ='$table' and 
                                        check_date='$newdate'";

        $result = mysqli_query($connect, $sql);
        $count = mysqli_num_rows($result);
        // echo $count;      
    ?>
    
    <?php
            // default color
            $p0 = 'green';
            $p1 = 'green';
            $p2 = 'green';
            $p3 = 'green';
            $p4 = 'green';
            $p5 = 'green';
            $p6 = 'green';
            $p7 = 'green';
            $p8 = 'green';
            $p9 = 'green';
            $p10 = 'green';
            $p11 = 'green';
            $p12 = 'green';
            $p13 = 'green';
            $p14 = 'green';
            $p15 = 'green';
            $p16 = 'green';
            $p17 = 'green';
            $p18 = 'green';
            $p19 = 'green';
            $p20 = 'green';
            $p21 = 'green';
            $p22 = 'green';
            $p23 = 'green';

            for ($i=0; $i < $count ; $i++) { 
                $row = mysqli_fetch_object($result);
                if ("00:00" === "{$row -> time_in}" && "01:00" === "{$row -> time_out}") {
                    $p0 = 'red';
                }
                elseif ("01:00" === "{$row -> time_in}" && "02:00" === "{$row -> time_out}") {
                    $p1 = 'red';
                }
                elseif ("02:00" === "{$row -> time_in}" && "03:00" === "{$row -> time_out}") {
                    $p2 = 'red';
                }
                elseif ("03:00" === "{$row -> time_in}" && "04:00" === "{$row -> time_out}") {
                    $p3 = 'red';
                }
                elseif ("04:00" === "{$row -> time_in}" && "05:00" === "{$row -> time_out}") {
                    $p4 = 'red';
                }
                elseif ("05:00" === "{$row -> time_in}" && "06:00" === "{$row -> time_out}") {
                    $p5 = 'red';
                }
                elseif ("06:00" === "{$row -> time_in}" && "07:00" === "{$row -> time_out}") {
                    $p6 = 'red';
                }
                elseif ("07:00" === "{$row -> time_in}" && "08:00" === "{$row -> time_out}") {
                    $p7 = 'red';
                }
                elseif ("08:00" === "{$row -> time_in}" && "09:00" === "{$row -> time_out}") {
                    $p8 = 'red';
                }
                elseif ("09:00" === "{$row -> time_in}" && "10:00" === "{$row -> time_out}") {
                    $p9 = 'red';
                }
                elseif ("10:00" === "{$row -> time_in}" && "11:00" === "{$row -> time_out}") {
                    $p10 = 'red';
                }
                elseif ("11:00" === "{$row -> time_in}" && "12:00" === "{$row -> time_out}") {
                    $p11 = 'red';
                }
                elseif ("12:00" === "{$row -> time_in}" && "13:00" === "{$row -> time_out}") {
                    $p12 = 'red';
                }
                elseif ("13:00" === "{$row -> time_in}" && "14:00" === "{$row -> time_out}") {
                    $p13 = 'red';
                }
                elseif ("14:00" === "{$row -> time_in}" && "15:00" === "{$row -> time_out}") {
                    $p14 = 'red';
                }
                elseif ("15:00" === "{$row -> time_in}" && "16:00" === "{$row -> time_out}") {
                    $p15 = 'red';
                }
                elseif ("16:00" === "{$row -> time_in}" && "17:00" === "{$row -> time_out}") {
                    $p16 = 'red';
                }
                elseif ("17:00" === "{$row -> time_in}" && "18:00" === "{$row -> time_out}") {
                    $p17 = 'red';
                }
                elseif ("18:00" === "{$row -> time_in}" && "19:00" === "{$row -> time_out}") {
                    $p18 = 'red';
                }
                elseif ("19:00" === "{$row -> time_in}" && "20:00" === "{$row -> time_out}") {
                    $p19 = 'red';
                }
                elseif ("20:00" === "{$row -> time_in}" && "21:00" === "{$row -> time_out}") {
                    $p20 = 'red';
                }
                elseif ("21:00" === "{$row -> time_in}" && "22:00" === "{$row -> time_out}") {
                    $p21 = 'red';
                }
                elseif ("22:00" === "{$row -> time_in}" && "23:00" === "{$row -> time_out}") {
                    $p22 = 'red';
                }
                elseif ("23:00" === "{$row -> time_in}" && "24:00" === "{$row -> time_out}") {
                    $p23 = 'red';
                }
                
            }
            echo    "<tr>
                        <th scope='row' class='text-center fs-4'>00:00 - 01:00</th>
                        <td style='color:{$p0};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>01:00 - 02:00</th>
                        <td style='color:{$p1};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>02:00 - 03:00</th>
                        <td style='color:{$p2};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>03:00 - 04:00</th>
                        <td style='color:{$p3};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>04:00 - 05:00</th>
                        <td style='color:{$p4};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>05:00 - 06:00</th>
                        <td style='color:{$p5};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>06:00 - 07:00</th>
                        <td style='color:{$p6};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>07:00 - 08:00</th>
                        <td style='color:{$p7};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>08:00 - 09:00</th>
                        <td style='color:{$p8};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>09:00 - 10:00</th>
                        <td style='color:{$p9};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>10:00 - 11:00</th>
                        <td style='color:{$p10};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>11:00 - 12:00</th>
                        <td style='color:{$p11};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>12:00 - 13:00</th>
                        <td style='color:{$p12};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>13:00 - 14:00</th>
                        <td style='color:{$p13};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>14:00 - 15:00</th>
                        <td style='color:{$p14};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>15:00 - 16:00</th>
                        <td style='color:{$p15};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>16:00 - 17:00</th>
                        <td style='color:{$p16};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>17:00 - 18:00</th>
                        <td style='color:{$p17};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>18:00 - 19:00</th>
                        <td style='color:{$p18};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>19:00 - 20:00</th>
                        <td style='color:{$p19};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>20:00 - 21:00</th>
                        <td style='color:{$p20};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>21:00 - 22:00</th>
                        <td style='color:{$p21};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>22:00 - 23:00</th>
                        <td style='color:{$p22};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
                    <tr>
                        <th scope='row' class='text-center fs-4'>23:00 - 24:00</th>
                        <td style='color:{$p23};' class='text-center d-flex justify-content-center my-1 align-items-center'><i class='fa-solid fa-circle-user fs-3'></i></td>
                    </tr>
            ";
     ?>                   
                    </tbody>
                </table>

    <!-- End of Table -->

    <?php
        echo "
            <form action='signin.php' method='post' class='text-center'>
                <input type='hidden' name='table' value='{$table}'>
                <input type='hidden' name='date' value='{$newdate}'>
                <input type='submit' value='Booking' class='btn btn-primary'>
            </form>
            ";
    ?>
</body>
</html>