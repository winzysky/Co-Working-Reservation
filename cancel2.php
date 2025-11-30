<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require("extra_file.php");?>
    <style>
    /* Customize the icon color */
    .swal2-question {
      color: red !important;
    }
    .swal2-icon.swal2-question {
      border-color: red !important;
    }
  </style>
    <title>Cancel2</title>
</head>
<body>
    
    <div class="text-center w-50 mx-auto mt-5 py-2 fs-2 rounded-pill bg-danger fw-bold text-white">Cancel Boooking</div>

    <?php
        $email = $_POST["email"];
        $pass = $_POST["password"];
        $date = $_POST["date"];

        $select_date = date("d/m/y", strtotime($date));
        // echo $select_date;

        require("connect.php");
        $result = mysqli_query($connect, "SELECT * FROM tb_login WHERE username = '$email' and pass = '$pass' and login_date = '$select_date'");
        $count = mysqli_num_rows($result);
       

        if ($count === 0) {
            echo "<div class='mx-auto h3 mt-5 text-center'>No Information about Your Boooking</div>";
            echo "<a href='lobby.php' type='button' class='btn btn-dark ms-5 mt-4'>Go back</a>";
        }
        else {
            echo "<table class='table table-hover mx-auto mt-5'>
            <thead>
                <tr class='text-center'>
                    <th scope='col'>Email</th>
                    <th colspan='2' scope='col'>Time in</th>
                    <!-- <th scope='col'>Time out</th> -->
                    <th scope='col'>Table</th>
                    <th scope='col'>Amount</th>
                    <th scope='col'>Delete</th>
                </tr>
            </thead>
            <tbody>";
        }
    ?>
        <?php
            for ($i=0; $i < $count; $i++) { 
                $row = mysqli_fetch_object($result);
                echo    "<tr >
                            <th scope='row' class='text-center'>{$row->username}</th>
                            <td colspan='2' class='text-center'>{$row->time_in} - {$row->time_out}</td>
                            <td class='text-center'>{$row->table_name}</td>
                            <td class='text-center'>{$row->amount}</td>
                            <td><a onclick='test({$row-> primaryID})' type='button' class='btn btn-danger text-white fw-bold'>Delete</a></td>
                        </tr>";
            }
        ?>

        <script>
            // confirm delete
            function test(id, table) {
                Swal.fire({
                title: "Delete this period ?",
                // text: "Delete this period !",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `delete.php?id=${id}`;
                }
                });
            }
        </script>
        <!-- <tr >
            <th scope="row" class='text-center'>66011300@kmitl.ac.th</th>
            <td colspan="2" class='text-center'>15:00 - 17:00</td>
            <td class='text-center'>A</td>
            <td class='text-center'>7</td>
            <td><a href='cancel1.php' type="button" class="btn btn-danger text-white fw-bold">Delete</a></td>
        </tr> -->
    </tbody>
    </table>
</body>
</html>