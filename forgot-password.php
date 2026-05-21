<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit']))
{
    $email=$_POST['email'];
    $mobile=$_POST['mobile'];
    $newpassword=md5($_POST['newpassword']);
    $sql ="SELECT Email FROM tbladmin WHERE Email=:email and MobileNumber=:mobile";
    $query= $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
    {
        $con="update tbladmin set Password=:newpassword where Email=:email and MobileNumber=:mobile";
        $chngpwd1 = $dbh->prepare($con);
        $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
        $chngpwd1->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        $chngpwd1->execute();
        echo "<script>alert('Your Password succesfully changed');</script>";
    }
    else {
        echo "<script>alert('Email id or Mobile no is invalid');</script>"; 
    }
}
?>

<!doctype html>
<html lang="en" class="no-focus">
    <head>       
        <title>Online DJ Management System - Forgot Password</title>
        <link rel="stylesheet" id="css-main" href="assets/css/codebase.min.css">
        <style>
            .glass-container {
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border-radius: 10px;
                border: 1px solid rgba(255, 255, 255, 0.18);
                box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            }
            .glass-input {
                background: rgba(255, 255, 255, 0.1) !important;
                border-color: rgba(255, 255, 255, 0.3) !important;
                color: #fff !important;
            }
            .glass-input::placeholder {
                color: rgba(255, 255, 255, 0.7) !important;
            }
            .glass-input:focus {
                background: rgba(255, 255, 255, 0.2) !important;
                border-color: rgba(255, 255, 255, 0.5) !important;
            }
            .glass-button {
                background: rgba(255, 255, 255, 0.2) !important;
                border: 1px solid rgba(255, 255, 255, 0.3) !important;
                color: #fff !important;
                transition: all 0.3s ease;
            }
            .glass-button:hover {
                background: rgba(255, 255, 255, 0.3) !important;
                transform: translateY(-2px);
            }
            .text-white {
                color: #fff !important;
            }
            .bg-image {
                background-size: cover;
                background-position: center;
                min-height: 100vh;
            }
        </style>
        <script type="text/javascript">
            function valid() {
                if(document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
                    alert("New Password and Confirm Password Field do not match!!");
                    document.chngpwd.confirmpassword.focus();
                    return false;
                }
                return true;
            }
        </script>
    </head>
    <body>
        <div id="page-container" class="main-content-boxed">
            <!-- Main Container -->
            <main id="main-container">
                <!-- Page Content -->
                <div class="bg-image" style="background-image: url('assets/img/photos/forgotbg.jpg');">
                    <div class="row mx-0 bg-black-op">
                        <div class="hero-static col-md-6 col-xl-8 d-none d-md-flex align-items-md-end">
                            <div class="p-30 invisible" data-toggle="appear">
                                <p class="font-size-h3 font-w600 text-white">
                                    DJROCKS Management System
                                </p>
                                <p class="font-italic text-white-op">
                                    Copyright &copy; <span class="js-year-copy"><?php echo date('Y'); ?></span>
                                </p>
                            </div>
                        </div>
                        <div class="hero-static col-md-6 col-xl-4 d-flex align-items-center invisible" data-toggle="appear" data-class="animated fadeInRight">
                            <div class="content content-full glass-container p-4">
                                <!-- Header -->
                                <div class="px-30 py-10 text-center">
                                    <a class="link-effect font-w700 text-white" href="login.php">
                                        <i class="si si-fire"></i>
                                        <span class="font-size-xl text-white">DJROCKS</span>
                                    </a>
                                    <h1 class="h3 font-w700 mt-30 mb-10 text-white">Password Recovery</h1>
                                    <h2 class="h5 font-w400 text-white mb-0">Enter your details below</h2>
                                </div>
                               
                                <form class="js-validation-signin px-30" method="post" name="chngpwd" onSubmit="return valid();">
                                    <div class="form-group row">
                                        <div class="col-12">
                                            <div class="form-material floating">
                                                <input type="email" class="form-control glass-input" required="true" name="email">
                                                <label for="login-username" class="text-white">Email Address</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-12">
                                            <div class="form-material floating">
                                                <input type="text" class="form-control glass-input" name="mobile" required="true" maxlength="10" pattern="[0-9]+">
                                                <label for="login-password" class="text-white">Mobile Number</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-12">
                                            <div class="form-material floating">
                                                <input class="form-control glass-input" type="password" name="newpassword" required="true"/>
                                                <label for="login-password" class="text-white">New Password</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-12">
                                            <div class="form-material floating">
                                                <input class="form-control glass-input" type="password" name="confirmpassword" required="true"/>
                                                <label for="login-password" class="text-white">Confirm Password</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-sm btn-hero btn-alt-primary glass-button" name="submit">
                                            <i class="si si-refresh mr-10"></i> Reset Password
                                        </button>
                                        <div class="mt-30">
                                            <a class="link-effect text-white mr-10 mb-5 d-inline-block" href="login.php">
                                                <i class="fa fa-user mr-5"></i> Back to Sign In
                                            </a>
                                        </div>
                                    </div>
                                </form>
                                <!-- END Sign In Form -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END Page Content -->
            </main>
            <!-- END Main Container -->
        </div>
        <!-- END Page Container -->

        <!-- Codebase Core JS -->
        <script src="assets/js/core/jquery.min.js"></script>
        <script src="assets/js/core/popper.min.js"></script>
        <script src="assets/js/core/bootstrap.min.js"></script>
        <script src="assets/js/core/jquery.slimscroll.min.js"></script>
        <script src="assets/js/core/jquery.scrollLock.min.js"></script>
        <script src="assets/js/core/jquery.appear.min.js"></script>
        <script src="assets/js/core/jquery.countTo.min.js"></script>
        <script src="assets/js/core/js.cookie.min.js"></script>
        <script src="assets/js/codebase.js"></script>

        <!-- Page JS Plugins -->
        <script src="assets/js/plugins/jquery-validation/jquery.validate.min.js"></script>

        <!-- Page JS Code -->
        <script src="assets/js/pages/op_auth_signin.js"></script>
    </body>
</html>