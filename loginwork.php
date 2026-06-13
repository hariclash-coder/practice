<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>interactice login work sapce</title>
    <link rel="stylesheet" href="worksapcecss.css">
    <!-- Basic Icons -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="workjs.js"></script>
</head>

<body>
    <div class="wrapper">
        <div class="container">
            <h1>Login </h1>
            <form  method="post">
                <div class="input-group">

                    <input type="text" id="username" name="username" required placeholder="enter your user name ">
                    <i class="bx bx-user" />
                </div>
                <div class="input-group">

                    <input type="password" id="password" name="password" required placeholder="enter your password">
                    <i class="bx bx-lock-keyhole-open" />
                </div>
                <div class="remember-forgot">
                    <label for="">
                        <input type="checkbox" name="hh"> remember me <br> <a href="remind.html">forgot
                            password?</a></label>

                </div>
                <button type="submit" name="signup"> submit </button>

                <div class="sign_up">
                    <label for="">
                        Don't have an account? <a href="register.html">Register</a></label>

                </div>

        </div>



        <?php
        include 'connection.php';
        
        
        
        $user=$_POST['username'];
        $pass=$_POST['password'];
        $query="INSERT INTO `log`(`userid`, `password`) VALUES ('$user','$pass')";
        mysqli_query($conn, $query);
        ?>

</body>

</html>