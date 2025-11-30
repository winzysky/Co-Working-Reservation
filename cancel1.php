<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require("extra_file.php")?>
    <title>Cancel</title>
</head>
<body>
    <div class="text-center w-50 mx-auto mt-5 py-2 fs-2 rounded-pill bg-danger fw-bold text-white">Cancel Boooking</div>
    <form class='mx-5 mt-4' action='cancel2.php' method='POST'>
    <div class="mb-3">
        <label class="form-label ms-1">Email</label>
        <input type="text" name='email' class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label ms-1">Password</label>
        <input type="password" name='password' class="form-control">
    </div>
    <div class="mb-3">
        <label class="form-label ms-1">Date</label>
        <input type="date" name='date' class="form-control">
    </div>
    <button type="submit" class="btn btn-primary mt-2">Submit</button>
    </form>

</body>
</html>