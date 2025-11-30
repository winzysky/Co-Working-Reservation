<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require("extra_file.php")?>
    <title>Success</title>
</head>
<body>
    
<!-- javascript  -->
<script>
        let currentDate = new Date();
        let futureDate = new Date(currentDate.getTime() + 11000);
        function timer() {
             var now_mili_sec = new Date().getTime();
             var remaining_sec = Math.floor( (futureDate - now_mili_sec) / 1000 );

             var day = Math.floor(remaining_sec / (3600 * 24));
             var hour = Math.floor((remaining_sec % (3600 * 24)) / 3600);
             var min = Math.floor((remaining_sec % 3600) / 60);
             var sec = Math.floor(remaining_sec % 60);

             document.querySelector("#sec").innerHTML = sec;
         }

         setInterval(timer, 1000); //1000 it means 1 sec

           

       window.onload = function() {
           // Swal2
           setTimeout(function() {
               Swal.fire({
               title: "<h1 class='text-white mx-auto rounded-pill p-2' style='width: 65%; background: #6dba32;'>Booking Success!</h1>",
               html:   `<div style="color: red; font-size: 18px;">
                           back to home page in <p id='sec' class='d-inline';></p> s
                       </div>`,
               icon: "success"
               }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {
                    window.location.href = "lobby.php"
                }
                });;
               $(".swal2-confirm").css("background","#545896")
           }, 500); // 0.5secs

           // Return to Home page
           setTimeout(function() {
               window.location.href = "lobby.php";
           }, 10000); // 10secs
       };
</script>

   <!-- Send Gmail -->
<?php
    $name = $_POST["email"];
    $pass = $_POST["password"];
    $selectdate = $_POST["date"];
    $Time_in = $_POST["time_in"];
    $Time_out = $_POST["time_out"];
    $table = $_POST["table"];
    $amount = $_POST["amount"];

    require("sentgmail1.php");
?>

<?php
    require("connect.php");

    date_default_timezone_set('Asia/Bangkok');
    // Get today's date in 'YYYY-MM-DD' format
    $currentDate = date('d/m/y');

    $sql = "INSERT INTO tb_login(username, pass, login_date, time_in, time_out, table_name,amount) VALUES('$name','$pass','$selectdate','$Time_in','$Time_out','$table',$amount)";
    $result = mysqli_query($connect, $sql);

    // Calculate period
    $diffInSeconds = strtotime($Time_out) - strtotime($Time_in);
    $hours = $diffInSeconds / 3600; // Convert seconds to hours
    // echo $hours;

    // hours = 5
    if ($hours === 5) {
        $time = new DateTime($Time_in);

        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');
        
        $time->modify('+1 hour');
        $H3 = $time->format('H:i');

        $time->modify('+1 hour');
        $H4 = $time->format('H:i');

        $time->modify('+1 hour');
        $H5 = $time->format('H:i');

        $time->modify('+1 hour');
        $H6 = $time->format('H:i');

        $period = [];
        $period[] = $H1;
        $period[] = $H2;
        $period[] = $H3;
        $period[] = $H4;
        $period[] = $H5;
        $period[] = $H6;
        // print_r($period);
        
        
        $raw_data = "INSERT INTO tb_check(email, check_date, time_in, time_out, check_table, member, color)
                     VALUES
                     ('$name','$selectdate','$period[0]','$period[1]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[1]','$period[2]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[2]','$period[3]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[3]','$period[4]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[4]','$period[5]','$table', '$amount', 'red')
                     ";

        // echo "<br> {$raw_data}";

        
        $add = mysqli_query($connect, $raw_data);
        if ($add) {
            // echo "added 5  period";
        }
    }
    // 4 hours
    else if($hours === 4) {
        $time = new DateTime($Time_in);

        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');
        
        $time->modify('+1 hour');
        $H3 = $time->format('H:i');

        $time->modify('+1 hour');
        $H4 = $time->format('H:i');

        $time->modify('+1 hour');
        $H5 = $time->format('H:i');

        $period = [];
        $period[] = $H1;
        $period[] = $H2;
        $period[] = $H3;
        $period[] = $H4;
        $period[] = $H5;
        // print_r($period);
        
        
        $raw_data = "INSERT INTO tb_check(email, check_date, time_in, time_out, check_table, member, color)
                     VALUES
                     ('$name','$selectdate','$period[0]','$period[1]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[1]','$period[2]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[2]','$period[3]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[3]','$period[4]','$table', '$amount', 'red')
                     ";

        // echo "<br> {$raw_data}";

        
        $add = mysqli_query($connect, $raw_data);
        if ($add) {
            // echo "added 4 period";
        }
    }
    // // 3 hours
    elseif($hours === 3) {
        $time = new DateTime($Time_in);

        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');
        
        $time->modify('+1 hour');
        $H3 = $time->format('H:i');

        $time->modify('+1 hour');
        $H4 = $time->format('H:i');

        $period = [];
        $period[] = $H1; // 0
        $period[] = $H2; // 1
        $period[] = $H3; // 2
        $period[] = $H4; // 3
        // print_r($period);
        
        
        $raw_data = "INSERT INTO tb_check(email, check_date, time_in, time_out, check_table, member, color)
                     VALUES
                     ('$name','$selectdate','$period[0]','$period[1]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[1]','$period[2]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[2]','$period[3]','$table', '$amount', 'red')
                     ";

        // echo "<br> {$raw_data}";

        
        $add = mysqli_query($connect, $raw_data);
        if ($add) {
            // echo "added 3 period";
        }
    }
    // // 2 hours
    else if($hours === 2) {
        $time = new DateTime($Time_in);

        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');
        
        $time->modify('+1 hour');
        $H3 = $time->format('H:i');

        $period = [];
        $period[] = $H1; // 0
        $period[] = $H2; // 1
        $period[] = $H3; // 2
        // print_r($period);
        
        
        $raw_data = "INSERT INTO tb_check(email, check_date, time_in, time_out, check_table, member, color)
                     VALUES
                     ('$name','$selectdate','$period[0]','$period[1]','$table', '$amount', 'red'),
                     ('$name','$selectdate','$period[1]','$period[2]','$table', '$amount', 'red')
                     ";

        // echo "<br> {$raw_data}";

        
        $add = mysqli_query($connect, $raw_data);
        if ($add) {
            // echo "added 2 period";
        }
    }
    // // 1 hours
    else if($hours === 1) {
        $time = new DateTime($Time_in);

        $H1 = $time->format('H:i');

        $time->modify('+1 hour');
        $H2 = $time->format('H:i');

        $period = [];
        $period[] = $H1; // 0
        $period[] = $H2; // 1
        // print_r($period);
        
        
        $raw_data = "INSERT INTO tb_check(email, check_date, time_in, time_out, check_table, member, color)
                     VALUES
                     ('$name','$selectdate','$period[0]','$period[1]','$table', '$amount', 'red')
                     ";

        // echo "<br> {$raw_data}";

        
        $add = mysqli_query($connect, $raw_data);
        if ($add) {
            // echo "added 1 period";
        }
        else {
            echo "Error";
        }
    }
?>
</body>
</html>



