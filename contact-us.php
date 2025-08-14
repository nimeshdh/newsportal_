<?php
session_start();
include('includes/config.php');

if(isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $message = mysqli_real_escape_string($con, $_POST['message']);
    
    
    if (!$con) {
        $error = "Database connection failed: " . mysqli_connect_error();
    } else {
        $query = mysqli_query($con, "INSERT INTO tblcontact(name, email, message) VALUES('$name', '$email', '$message')");
        
        if($query) {
            $msg = "Message sent successfully!";
        } else {
            $error = "Database error: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Us </title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    <style>
        .navbar{
            top: 0;
    left: 0;
    width: 100%;
    position: fixed;
        }
        .contact-header {
            background: linear-gradient(135deg, #003366 0%, #004080 100%);
            padding: 100px 0;
            margin-bottom: 50px;
        }
        .contact-header h1 {
            color: #fff;
            font-size: 3rem;
            font-weight: 700;
        }
        
        .contact-form {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
        }
        .contact-info {
            
            padding: 30px;
            border-radius: 10px;
        }
        .info-item {
            margin-bottom: 20px;
        }
        .info-item i {
            color: #003366;
            font-size: 24px;
            margin-right: 10px;
        }
        .form-control {
            border: 2px solid #eee;
            padding: 15px;
            margin-bottom: 20px;
        }
        .btn-submit {
            background: #003366;
            color: #fff;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            background: #004080;
            transform: translateY(-2px);
        }
        .alert {
            border-radius: 5px;
            margin-bottom: 20px;
        }
        ::-webkit-scrollbar{
  width: 10px;
  background-color: #f1f1f1;
  border-radius: 8px;

}

::-webkit-scrollbar-thumb{
   background-color:#003366;
   border-radius: 8px;
}
::-webkit-scrollbar-thumb:hover{
  background-color: #0056b3;
}
    </style>
</head>
<body>
    <?php include('includes/header.php');?>

    <div class="contact-header text-center">
        <div class="container">
            <h1>Contact Us</h1>
            <p class="text-white">Get in touch with us</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="contact-form">
                    <?php if(isset($msg)){ ?>
                        <div class="alert alert-success"><?php echo $msg; ?></div>
                    <?php } ?>
                    <?php if(isset($error)){ ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php } ?>
                    
                    <form method="post">
                        <div class="form-group">
                            <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" name="message" rows="6" placeholder="Your Message" required></textarea>
                        </div>
                        <button type="submit" name="submit" class="btn btn-submit">Send Message</button>
                    </form>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="contact-info">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <h4>Our Location</h4>
                        <p>Sifal,Kathmandu,Nepal</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <h4>Call Us</h4>
                        <p>+977 9742870682</p>
                        <p>+977 9847690662</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <h4>Email Us</h4>
                        <p>contact@texasnews.com</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <h4>Working Hours</h4>
                        <p>Mon - Fri: 9:00 AM - 5:00 PM</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php');?>
    
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/your-kit-code.js"></script>
</body>
</html>