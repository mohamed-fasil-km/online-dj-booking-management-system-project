<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $mobnum = $_POST['mobnum'];
    $email = $_POST['email'];
    $msg = $_POST['message'];
    
    $sql = "insert into tbluser(Name,MobileNumber,Email,Message) values(:name,:mobnum,:email,:msg)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    $query->bindParam(':mobnum', $mobnum, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':msg', $msg, PDO::PARAM_STR);
    $query->execute();
    $LastInsertId = $dbh->lastInsertId();
    
    if ($LastInsertId > 0) {
        echo '<script>alert("Your Message Has Been Sent. We Will Contact You Soon")</script>';
        echo "<script>window.location.href ='contact.php'</script>";
    } else {
        echo '<script>alert("Something Went Wrong. Please try again")</script>';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Online DJ Management System || Contact Us</title>
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<!-- Custom Theme files -->
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    /* Background with blur effect */
    body {
        background: linear-gradient(135deg, #6e8efb, #a777e3);
        min-height: 100vh;
        background-attachment: fixed;
        font-family: 'Raleway', sans-serif;
    }
    
    /* Glassmorphism container */
    .glass-container {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
        padding: 30px;
        margin-bottom: 30px;
    }
    
    /* Contact Information Section */
    .contact-info {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        color: white;
    }
    
    .contact-info h3 {
        color: #fff;
        margin-bottom: 20px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .contact-info p, .contact-info a {
        color: #fff;
        font-size: 16px;
        margin-bottom: 15px;
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    
    .contact-info a:hover {
        color: #ffeb3b;
        text-decoration: none;
    }
    
    /* Working Hours Section */
    .working-hours {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        padding: 25px;
        border-radius: 15px;
        margin-bottom: 30px;
        color: white;
    }
    
    .working-hours h4 {
        color: #fff;
        margin-bottom: 20px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .working-hours ul {
        list-style: none;
        padding: 0;
    }
    
    .working-hours li {
        margin-bottom: 10px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }
    
    .working-hours li:last-child {
        border-bottom: none;
    }
    
    .working-hours strong {
        color: #ffeb3b;
    }
    
    /* Contact Form Section */
    .contact-form {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
    }
    
    .contact-form h3 {
        color: #fff;
        margin-bottom: 20px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .contact-form p {
        color: rgba(255,255,255,0.8);
        margin-bottom: 20px;
    }
    
    .contact-form label {
        font-weight: 600;
        color: #fff;
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    
    .contact-form .form-control {
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.3);
        border-radius: 8px;
        padding: 12px 15px;
        margin-bottom: 20px;
        color: #fff;
    }
    
    .contact-form .form-control::placeholder {
        color: rgba(255,255,255,0.6);
    }
    
    .contact-form .form-control:focus {
        background: rgba(255,255,255,0.3);
        color: #fff;
        box-shadow: 0 0 0 0.2rem rgba(255,255,255,0.25);
    }
    
    .contact-form .btn-primary {
        background: rgba(255, 255, 255, 0.3);
        border: 1px solid rgba(255,255,255,0.4);
        padding: 12px 30px;
        font-weight: 600;
        color: #fff;
        border-radius: 8px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .contact-form .btn-primary:hover {
        background: rgba(255, 255, 255, 0.4);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    /* Testimonials Section */
    .testimonial-card {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        padding: 20px;
        border-radius: 15px;
        margin-bottom: 20px;
        border-left: 4px solid #ffeb3b;
        color: white;
    }
    
    .testimonial-text {
        font-style: italic;
        margin-bottom: 15px;
    }
    
    .testimonial-author {
        font-weight: bold;
        text-align: right;
        color: #ffeb3b;
    }
    
    /* Previous styles remain the same until .social-icons */
    
    .social-icons {
        text-align: center;
        margin-top: 30px;
        background: rgba(255, 255, 255, 0.3); /* Increased opacity */
        backdrop-filter: blur(8px);
        padding: 20px;
        border-radius: 15px;
    }
    
    .social-icons h4 {
        color: #fff;
        margin-bottom: 20px;
    }
    
    .social-icons a {
        color: #fff;
        font-size: 24px;
        margin: 0 10px;
        transition: all 0.3s ease;
        background: rgba(255,255,255,0.3); /* Increased opacity */
        padding: 12px;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Breadcrumb styling */
    .breadcrumb {
        background: rgba(255,255,255,0.2);
        border-radius: 50px;
        padding: 10px 20px;
    }
    
    .breadcrumb a {
        color: #fff;
    }
    
    /* Header adjustments */
    h2 {
        color: #fff;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
</style>
</head>
<body>
<?php include_once('includes/header.php');?>
<div class="content">
    <div class="container">         
        <ol class="breadcrumb">
            <li><a href="index.php">Home</a></li>
            <li class="active">Contact</li>      
        </ol>
        
        <div class="glass-container">
            <h2>Contact Us</h2>
            
            <?php
            $sql = "SELECT * from tblpage where PageType='contactus'";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);

            if($query->rowCount() > 0) {
                foreach($results as $row) { ?>
                    <div class="contact-info">
                        <h3><i class="fas fa-map-marker-alt"></i> Our Location</h3>
                        <p><?php echo htmlentities($row->PageDescription);?></p>
                        
                        <h3><i class="fas fa-envelope"></i> Email Us</h3>
                        <a href="mailto:<?php echo htmlentities($row->Email);?>"><?php echo htmlentities($row->Email);?></a>
                        
                        <h3><i class="fas fa-phone"></i> Call Us</h3>
                        <a href="tel:<?php echo htmlentities($row->MobileNumber);?>"><?php echo htmlentities($row->MobileNumber);?></a>
                    </div>
                <?php }
            } ?>

            <div class="row">
                <div class="col-md-6">
                    <div class="contact-form">
                        <h3>Send Us a Message</h3>
                        <p>Fill out the form below and we'll get back to you soon</p>
                        <form method="post">
                            <div class="form-group">
                                <label for="name">Your Name:</label>
                                <input type="text" class="form-control" id="name" name="name" required placeholder="Enter your name">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address:</label>
                                <input type="email" class="form-control" id="email" name="email" required placeholder="Enter your email">
                            </div>
                            <div class="form-group">
                                <label for="mobnum">Mobile Number:</label>
                                <input type="tel" class="form-control" id="mobnum" name="mobnum" required maxlength="10" pattern="[0-9]+" placeholder="Enter your mobile number">
                            </div>
                            <div class="form-group">
                                <label for="message">Your Message:</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Type your message here"></textarea>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="working-hours">
                        <h4><i class="far fa-clock"></i> Working Hours</h4>
                        <ul>
                            <li><strong>Monday - Friday:</strong> 10:00 AM - 10:00 PM</li>
                            <li><strong>Saturday:</strong> 10:00 AM - 12:00 AM</li>
                            <li><strong>Sunday:</strong> 12:00 PM - 10:00 PM</li>
                            <li><strong>Special Events:</strong> 24/7 Available</li>
                        </ul>
                    </div>
                    
                    <div class="testimonial-card">
                        <div class="testimonial-text">
                            "DJ Rocks made our wedding unforgettable! The music was perfect and they kept everyone dancing all night."
                        </div>
                        <div class="testimonial-author">
                            - Dabzee & vedan
                        </div>
                    </div>
                    
                    <div class="social-icons">
                        <h4>Connect With Us</h4>
                        <a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                        <a href="#" target="_blank"><i class="fab fa-youtube"></i></a>
                        <a href="https://wa.me/919999772233" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once('includes/footer.php');?>

</body>
</html>