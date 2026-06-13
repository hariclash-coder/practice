<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>interactice login work sapce</title>
    <link rel="stylesheet" href="worksapcecss.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="workjs.js"></script>
</head>

<body>
    <div class="wrapper">
        <div class="container">
            <h1>CREATE ACCOUNT </h1>
            <form action="#" method="post">
                <div class="input-group">

                    <input type="text" id="username_new" name="username" required placeholder="enter your user name ">
                    <i class="bx bx-user" />
                </div>
                <div class="input-group">

                    <input type="password" id="password_new" name="password_new" required
                        placeholder="enter your new password">
                    <i class="bx bx-lock-keyhole-open" />
                </div>
                <div class="input-group">

                    <input type="password" id="confirm_password" name="confirm_password" required
                        placeholder="confirm your password">
                    <i class="bx bx-lock-keyhole-open" />
                </div>

                <button type="submit" name="signup"> submit </button>
                <center>
                    <h6 style="margin-top: 10px;">Thanking you for registering!</h6>
                </center>
                <?php
                include 'connection.php';
                $user = $_POST['username'];

                $pass1 = $_POST['password_new'];
                $pass2 = $_POST['confirm_password'];
                if ($pass1 === $pass2) {
                    echo "Passwords match, proceed with registration";
                    $query = "INSERT INTO `log`(`userid`, `password`) VALUES ('$user','$pass2')";
                } else {
                    echo "Passwords do not match";
                }



                mysqli_query($db, $query);
                ?>

        </div>

</body>

</html>