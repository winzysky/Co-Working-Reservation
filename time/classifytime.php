<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the 'time_in' and 'time_out' input from the form
    $timeIn = $_POST['time_in'];
    $timeOut = $_POST['time_out'];

    $time = new DateTime($timeIn);

    // Add 1 hour
    $time->modify('+1 hour');

    // Display the result
    echo $time->format('H:i');  // Outputs 13:00

    // Convert both time inputs to hours and minutes
//     $timeIn = strtotime($timeIn);
//     $timeOut = strtotime($timeOut);

//     // Create an array for time slots
//     $timeSlots = [
//         "12:00 - 13:00" => [strtotime("12:00"), strtotime("13:00")],
//         "13:00 - 14:00" => [strtotime("13:00"), strtotime("14:00")],
//         "14:00 - 15:00" => [strtotime("14:00"), strtotime("15:00")],
//         "15:00 - 16:00" => [strtotime("15:00"), strtotime("16:00")]
//     ];

//     // Classify time_in and time_out for each slot
//     foreach ($timeSlots as $slot => $range) {
//         $startTime = $range[0];
//         $endTime = $range[1];
        
//         // Check if the time_in or time_out falls within the slot range
//         if (($timeIn >= $startTime && $timeIn < $endTime) || ($timeOut > $startTime && $timeOut <= $endTime)) {
//             echo "Reservation covers time slot: $slot<br>";
//         }
//     }
    
//     // Handle case where the input doesn't fall into any time slots
//     if (($timeIn < strtotime("12:00") || $timeOut > strtotime("16:00"))) {
//         echo "Time is outside the valid reservation period (12:00 - 16:00).";
//     }
// } else {
//     echo "Invalid request method.";
}
?>
