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
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="manage.php" method="POST">
        
                    <div class="auth-credentials m-b-xxl">
                        <label for="signUpUsername" class="form-label">Name</label>
                        <input name="name" type="text" class="form-control m-b-md <?php if(isset($_SESSION['name_error'])){ echo "is-invalid"; } ?>" id="signUpUsername" aria-describedby="signUpUsername" placeholder="Enter Name" value="<?php if(isset($_SESSION['name_value'])){ echo $_SESSION['name_value'];} unset($_SESSION['name_value']); ?>">
        
        
                        <!-- Name Error Start -->
                        <?php if(isset($_SESSION['name_error'])){ ?>
                            <div id="emailHelp" class="form-text m-b-md text-danger"> <?php echo $_SESSION['name_error']; ?> </div>
                        <?php } unset($_SESSION['name_error']); ?>
                        <!-- Name Error END -->
        
        
                        <label for="signUpEmail" class="form-label">Email address</label>
                        <input name="email" type="text" class="form-control m-b-md <?php if(isset($_SESSION['email_error'])){ echo "is-invalid"; } ?>" id="signUpEmail" aria-describedby="signUpEmail" placeholder="example@neptune.com" value="<?php if(isset($_SESSION['email_value'])){ echo $_SESSION['email_value'];} unset($_SESSION['email_value']); ?>">
        
                        <!-- Email Error Start -->
                            <?php if(isset($_SESSION['email_error'])){ ?>
                                <div id="emailHelp" class="form-text m-b-md text-danger"> <?php echo $_SESSION['email_error']; ?> </div>
                            <?php } unset($_SESSION['email_error']); ?>
                        <!-- Email Error END -->
        
                        <label for="signUpPassword" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control <?php if(isset($_SESSION['password_error'])){ echo "is-invalid"; } ?>" id="signUpPassword" aria-describedby="signUpPassword" placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;">
        
                        <!-- Password Error Start -->
                        <?php if(isset($_SESSION['password_error'])){ ?>
                            <div id="emailHelp" class="form-text m-b-md text-danger"> <?php echo $_SESSION['password_error']; ?> </div>
                        <?php } unset($_SESSION['password_error']); ?>
                        <!-- Password Error END -->
        
                        <!-- Password Toggle -->
                        <div style="margin-top:15px; margin-bottom:10px;">
                            <input type="checkbox" onclick="showPassword()">  Show Password
                        </div>
                        <!-- Password Toggle -->
        
                        <label for="signUpPassword" class="form-label">Confirm Password</label>
                        <input type="password" name="c_password" class="form-control <?php if(isset($_SESSION['c_password_error'])){ echo "is-invalid"; } ?>" id="c_signUpPassword" aria-describedby="signUpPassword" placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;">
        
                        <!-- C_Password Error Start -->
                        <?php if(isset($_SESSION['c_password_error'])){ ?>
                            <div id="emailHelp" class="form-text m-b-md text-danger"> <?php echo $_SESSION['c_password_error']; ?> </div>
                        <?php } unset($_SESSION['c_password_error']); ?>
                        <!-- c_Password Error END -->
        
                        <!-- C_Password Toggle -->
                        <div style="margin-top:15px; margin-bottom:5px;">
                            <input type="checkbox" onclick="c_showPassword()">  Show Password
                        </div>
                        <!-- C_Password Toggle -->
        
                    </div>
        
                    
        
                    <div class="auth-submit">
                        <button name="reg_btn" class="btn btn-primary">Sign Up</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
 