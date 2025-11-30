<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php require("extra_file.php");?>
    <title>Admin Verify</title>
</head>
<body>
    <div class='h1 text-center mt-5'>Admin Verify</div>

    <div class="mx-4 mt-4">
        <label class="form-label">Password</label>
        <input type="password" class="form-control pass">
        <button onclick='verify()' type="submit" class="btn btn-primary mt-2">Submit</button>
    </div>
    
    <script>
        function verify() {
            var pass = $(".pass").val()
            // true
            if (pass === "1234") {
                window.location.href = "admin.php";
            }
            // false
            else {
                Swal.fire({
                icon: "error",
                title: "Wrong...",
                text: "Look like you are not admin!",
                footer: '<a href="#">Go to Reservation page</a>'
                });
            }
            
        }
    </script>
</body>
</html>