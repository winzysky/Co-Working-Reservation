<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require("extra_file.php");?>
    <title>Admin</title>
</head>
<body>
    <?php $today_date = date('d/m/y');?>

    <h1 style="width: 25%;" class="text-center mt-4 bg-warning mx-auto rounded-pill p-1"><?php echo "{$today_date}"?></h1>
    <form action="adminselect.php" method="POST" class="d-flex justify-content-center mt-3 align-items-center">
        <div class="fs-4">Select Date</div>
        <input type="date" name="pick_date" style="outline: none;" class="border-0 outline-none ms-4">
        <button type="submit" class="btn btn-primary ms-4">Search</button>
    </form>
    
    <?php
        require("connect.php");
        

        $all = "SELECT * FROM tb_check WHERE check_date = '{$today_date}'
                ORDER BY time_in ASC, email ASC";
        $result = mysqli_query($connect, $all);
        // var_dump($row);
        $count = mysqli_num_rows($result);
        // echo $count;
        $action='';

        echo    "<table style='display:$action;' class='table w-75 mx-auto mt-3'>
                    <thead>
                        <tr>
                        <th scope='col'>Email</th>
                        <th scope='col'>Date</th>
                        <th scope='col' class='text-center'>Time in</th>
                        <th scope='col' class='text-center'>Time out</th>
                        <th scope='col' class='text-center'>Table No.</th>
                        <th scope='col' class='text-center'>Amount</th>
                        <th scope='col' class='text-center'>Check</th>
                        </tr>
                    </thead>
                    <tbody class='table-group-divider'>";
        for ($i=0; $i < $count ; $i++) { 
            $row = mysqli_fetch_object($result);
            echo   "<tr class=''>
                        <th scope='row'>{$row -> email}</th>
                        <td>{$row -> check_date}</td>
                        <td class='text-center'>{$row -> time_in}</td>
                        <td class='text-center'>{$row -> time_out}</td>
                        <td class='text-center'>{$row -> check_table}</td>
                        <td class='text-center'>{$row -> member}</td>
                        <td class='text-center'>
                            <a href='changetogreen.php?id={$row -> check_id}' style='color:{$row -> color} !important;' class='fa-solid fa-circle fs-4 text-decoration-none border-0'></a>
                        </td>
                    </tr>";
        }

        echo        "</tbody>
                </table>";

    ?>
</body>
</html>