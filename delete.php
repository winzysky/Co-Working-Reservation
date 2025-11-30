<?php
    date_default_timezone_set('Asia/Bangkok');
    require("connect.php");
    require("extra_file.php");
    $id = $_GET["id"];

    $result = mysqli_query($connect, "SELECT * from tb_login WHERE primaryID = {$id}");
    $row = mysqli_fetch_object($result);
    $Time_in = $row->time_in;
    $Time_out = $row->time_out;
    $diffInSeconds = strtotime($Time_out) - strtotime($Time_in);
    $hours = $diffInSeconds / 3600; // Convert seconds to hours
    $time = new DateTime($Time_in);

    if($hours === 5) {
        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');
        
        $time->modify('+1 hour');
        $H3 = $time->format('H:i');

        $time->modify('+1 hour');
        $H4 = $time->format('H:i');

        $time->modify('+1 hour');
        $H5 = $time->format('H:i');

        // echo $row->username;
        $remove = mysqli_query($connect, "DELETE FROM tb_check WHERE email='{$row->username}' and time_in IN ('$H1', '$H2', '$H3', '$H4', '$H5')");
        
        if ($remove) {
            // echo "delete";
        }
    }
    elseif ($hours === 4) {
        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');
        
        $time->modify('+1 hour');
        $H3 = $time->format('H:i');

        $time->modify('+1 hour');
        $H4 = $time->format('H:i');

        // echo $row->username;
        $remove = mysqli_query($connect, "DELETE FROM tb_check WHERE email='{$row->username}' and time_in IN ('$H1', '$H2', '$H3', '$H4')");
        
        if ($remove) {
            // echo "delete";
        }
    }
    elseif ($hours === 3) {
        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');
        
        $time->modify('+1 hour');
        $H3 = $time->format('H:i');

        // echo $row->username;
        $remove = mysqli_query($connect, "DELETE FROM tb_check WHERE email='{$row->username}' and time_in IN ('$H1', '$H2', '$H3')");
        
        if ($remove) {
            // echo "delete";
        }
    }
    elseif ($hours === 2) {
        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');

        // echo $row->username;
        $remove = mysqli_query($connect, "DELETE FROM tb_check WHERE email='{$row->username}' and time_in IN ('$H1', '$H2')");
        
        if ($remove) {
            // echo "delete";
        }
    }
    elseif ($hours === 1) {
        $H1 = $time->format('H:i');

        // echo $row->username;
        $remove = mysqli_query($connect, "DELETE FROM tb_check WHERE email='{$row->username}' and time_in IN ('$H1')");
        
        if ($remove) {
            // echo "delete";
        }
    }

  
    
    // tb_login
    $delete = mysqli_query($connect, "DELETE FROM tb_login WHERE primaryID = '{$id}'");
    if ($delete) {
        echo    "<div class='text-center bg-danger text-white h1 mt-4 mx-auto p-2 rounded-pill w-75'>Your Booking are Deleted!</div>
                 <button type='button' class='backButton btn btn-dark ms-2 mt-4'>Go back</button>
                ";

       
       
        
    }


?>

<script>
    $(document).ready(function(){
        $(".backButton").click(function() {
            window.history.back();
        });
    });
</script>


