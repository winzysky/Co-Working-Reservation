<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require("extra_file.php");?>
    <title>Verify</title>
</head>
<body>
    <form action="done.php" method="POST" class="w-75 mx-auto mt-5">
            <div class="h1 mx-auto text-center">Verify</div>
            <div class="mb-3">
                <label class="form-label ms-1">Gmail</label>
                <input type="text" class="form-control" name="email" placeholder="please enter your Email">
            </div>
            <div class="mb-3">
                <label class="form-label ms-1">Password</label>
                <input type="password" class="form-control" name="password" placeholder="From sign-in page">
            </div>
            <div class="mb-3">
                <label class="form-label ms-1">Check in Time</label>
                <input id='startTime' type="time" class="form-control" name="time_in">
            </div>
            <div class="mb-3">
                <label class="form-label ms-1">Check Out Time</label>
                <input id='endTime' type="time" class="form-control" name="time_out">
            </div>
            <div class="mb-3">
                <label class="form-label ms-1">Amount</label>
                <input type="number" class="form-control" name="amount">
            </div>
            <div class="mb-3">
                <label class="form-label ms-1">Table</label>
                <input type="text" class="form-control" name="table">
            </div>
            <button id='submitButton' type="submit" class="btn btn-primary" name="send">Submit</button>
    </form>

</body>
</html>