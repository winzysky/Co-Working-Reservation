<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BS -->
    <?php require("extra_file.php")?>
    <title>Document</title>
</head>
<body>

    <?php
        $date = $_POST["date"];
        $table = $_POST["table"];

        echo "
            <form action='success.php' method='POST' class='w-75 mx-auto mt-5'>
                <div class='h1 mx-auto text-center'>Sign In</div>
                <div class='mb-3'>
                    <label class='form-label ms-1'>Email</label>
                    <input type='text' class='form-control' name='email' placeholder='please enter your student email'>
                </div>
                <div class='mb-3'>
                    <label class='form-label ms-1'>Password</label>
                    <input type='password' class='form-control' name='password'>
                </div>
                <div class='mb-3'>
                    <label class='form-label ms-1'>Date</label>
                    <input type='text' class='form-control' name='date' value='{$date}' readonly>
                </div>
                <div class='mb-3'>
                    <label class='form-label ms-1'>Check in Time *The time must be end with : 00</label>
                    <input id='startTime' type='time' class='form-control' name='time_in'>
                </div>
                <div class='mb-3'>
                    <label class='form-label ms-1'>Check Out Time</label>
                    <input id='endTime' type='time' class='form-control' name='time_out'>
                </div>
                <div class='mb-3'>
                    <label class='form-label ms-1'>Amount</label>
                    <input id='member' type='number' class='form-control' name='amount'>
                </div>
                <div class='mb-3'>
                    <label class='form-label ms-1'>Table</label>
                    <input id='table' type='text' class='form-control' name='table' value='{$table}' readonly>
                </div>
                <button id='submitButton' type='submit' name='send' class='btn btn-primary'>Submit</button>
            </form>
            ";
    ?>

    <!-- <form action='success.php' method='POST' class='w-75 mx-auto mt-5'>
        <div class='h1 mx-auto text-center'>Sign In</div>
        <div class='mb-3'>
            <label class='form-label ms-1'>Email</label>
            <input type='text' class='form-control' name='email' placeholder='please enter your student email'>
        </div>
        <div class='mb-3'>
            <label class='form-label ms-1'>Password</label>
            <input type='password' class='form-control' name='password'>
        </div>
        <div class='mb-3'>
            <label class='form-label ms-1'>Date</label>
            <input type='text' class='form-control' name='date'>
        </div>
        <div class='mb-3'>
            <label class='form-label ms-1'>Check in Time</label>
            <input id='startTime' type='time' class='form-control' name='time_in'>
        </div>
        <div class='mb-3'>
            <label class='form-label ms-1'>Check Out Time</label>
            <input id='endTime' type='time' class='form-control' name='time_out'>
        </div>
        <div class='mb-3'>
            <label class='form-label ms-1'>Amount</label>
            <input id='member' type='number' class='form-control' name='amount'>
        </div>
        <div class='mb-3'>
            <label class='form-label ms-1'>Table</label>
            <input id='table' type='text' class='form-control' name='table' value=''>
        </div>
        <button id='submitButton' type='submit' name='send' class='btn btn-primary'>Submit</button>
    </form> -->

    <!-- time script -->
    <script>
        $(document).ready(function() {
            $('#startTime, #endTime').on('input', function() {
                checkTimeDifference();
                validateTimeInputs();
            });

            function validateTimeInputs() {
                var timeInValue = $('#startTime').val();
                var timeOutValue = $('#endTime').val();
                
                var timeInValid = timeInValue.endsWith(':00');
                var timeOutValid = timeOutValue.endsWith(':00');

                $('#startTime').on('blur', function() {
                    if (timeInValid === false) {
                        console.log(timeInValid)
                        Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "Something went wrong!",
                        footer: '<a href="#">Why do I have this issue?</a>'
                        });
                    }
                    else if (timeInValid === true){
                        Swal.fire({
                        title: "Good job!",
                        text: "You clicked the button!",
                        icon: "success"
                        });
                    }
                });

                $('#endTime').on('blur', function() {
                    if (timeOutValid === false) {
                        Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "Something went wrong!",
                        footer: '<a href="#">Why do I have this issue?</a>'
                        });
                    }
                    else if (timeOutValid === true){
                        Swal.fire({
                        title: "Good job!",
                        text: "You clicked the button!",
                        icon: "success"
                        });
                    }
                });
                $('#submitButton').prop('disabled', !(timeInValid && timeOutValid));
                $('#startTime, #endTime').on('input', validateTimeInputs);
            }

            function checkTimeDifference() {
                // const startTime = $('#startTime').val();
                // const endTime = $('#endTime').val();
                
                // if (startTime && endTime) {
                // // Convert times to Date objects to calculate the difference
                // const start = new Date(`1970-01-01T${startTime}:00`);
                // const end = new Date(`1970-01-01T${endTime}:00`);
                
                // // Calculate the difference in milliseconds
                // const timeDifference = end - start;
                
                
                // // Convert the time difference to hours
                // const timeDifferenceInHours = timeDifference / (1000 * 60 * 60);
                // // console.log(timeDifferenceInHours)
                // // If the time difference is more than 5 hours, disable the button
                // if (timeDifferenceInHours > 5) {
                //     $('#submitButton').attr('disabled', true);
                //     console.log("more than 5")
                    
                // } else {
                //     $('#submitButton').attr('disabled', false);
                //     console.log("less than 5")
                // }

                $('#endTime').on('blur', function() {
                    const startTime = $('#startTime').val();
                    const endTime = $('#endTime').val();
                    
                    if (startTime && endTime) {
                    // Convert times to Date objects to calculate the difference
                    const start = new Date(`1970-01-01T${startTime}:00`);
                    const end = new Date(`1970-01-01T${endTime}:00`);
                    
                    // Calculate the difference in milliseconds
                    const timeDifference = end - start;
                    
                    
                    // Convert the time difference to hours
                    const timeDifferenceInHours = timeDifference / (1000 * 60 * 60);
                    // console.log(timeDifferenceInHours)
                    // If the time difference is more than 5 hours, disable the button
                    if (timeDifferenceInHours > 5) {
                        $('#submitButton').attr('disabled', true);
                        console.log("more than 5")
                        
                    } else {
                        $('#submitButton').attr('disabled', false);
                        console.log("less than 5")
                    }}
                    });
                }
            
                
            

            // Button enable
            // $('#submitButton').on('click', function() {
            //    alert("TID")
            // });
});
    </script>

     <!-- check table and member -->
     <script>
        $(document).ready(function() {

            $('#member').on('input', function() {
                var member = parseInt($('#member').val())
                var table = $("#table").val()
                
                // Large table for 5 people up
                if (table == "A" || table == "B"|| table == "C" || table == "D") {
                    if (member > 4) {
                    // alert("large table")
                    // Enable
                    $('#submitButton').prop('disabled', false);
                    }
                    else if (member <= 4) {
                        alert("Your member are not relate to the table size")
                        // disable
                        $('#submitButton').prop('disabled', true);
                    }
                }
                // small table for less than 4
                else {
                    if (member > 4) {
                        alert("Your member are not relate to the table size")
                        // disable
                        $('#submitButton').prop('disabled', true);
                    }
                    else if (member <= 4) {
                        // alert("small table")
                        // enable
                        $('#submitButton').prop('disabled', false);
                    }
                }
            });

            
        })
     </script>
</body>
</html>