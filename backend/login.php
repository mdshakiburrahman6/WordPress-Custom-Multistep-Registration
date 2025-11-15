<?php

session_start();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

<div class="main">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                 <form action="manage.php" method="POST">
                <div class="auth-credentials m-b-xxl">
                    <label for="signInEmail" class="form-label">Email address</label>
                    <input type="text" name="log_email" class="form-control m-b-md <?php if(isset($_SESSION['log_email_error'])){ echo "is-invalid"; } ?>" id="signInEmail" aria-describedby="signInEmail" placeholder="example@neptune.com" value="<?php if(isset($_SESSION['email_value'])){ echo $_SESSION['email_value'];} unset($_SESSION['email_value']); ?>">

                    <!-- Email Error Start -->
                        <?php if(isset($_SESSION['log_email_error'])){ ?>
                            <div id="emailHelp" class="form-text m-b-md text-danger"> <?php echo $_SESSION['log_email_error']; ?> </div>
                        <?php } unset($_SESSION['log_email_error']); ?>
                    <!-- Email Error END -->

                    <label for="signInPassword" class="form-label">Password</label>
                    <input type="password" name="log_password" class="form-control <?php if(isset($_SESSION['log_password_error'])){ echo "is-invalid"; } ?>" id="signInPassword" aria-describedby="signInPassword" placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;">
                </div>

                <!-- Password Error Start -->
                    <?php if(isset($_SESSION['log_password_error'])){ ?>
                        <div id="emailHelp" class="form-text m-b-md text-danger"> <?php echo $_SESSION['log_password_error']; ?> </div>
                    <?php } unset($_SESSION['log_password_error']); ?>
                <!-- Password Error END -->

                <!-- Password Toggle -->
                    <div style="margin-top:15px; margin-bottom:10px;">
                        <input type="checkbox" onclick="showPassword()">  Show Password
                    </div>
                <!-- Password Toggle -->

                <div class="auth-submit">
                    <button name="log_btn" class="btn btn-primary">Sign In</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>