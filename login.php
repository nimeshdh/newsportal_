<?php
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Login to Texas News Portal">
  <meta name="author" content="Texas News Portal">

  <title>Login - Texas News Portal</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <!-- Custom styles -->
  <link href="css/modern-business.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    .navbar{
        top: 0;
    left: 0;
    width: 100%;
    position: fixed;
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
        /* Add these new styles */
        .login-form-container {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .form-group label {
            font-weight: 500;
            color: #003366;
            margin-bottom: 10px;
        }
        .form-control {
            padding: 12px;
            border-radius: 5px;
            border: 1px solid #e0e0e0;
            margin-bottom: 20px;
        }
        .form-control:focus {
            border-color: #004080;
            box-shadow: 0 0 0 0.2rem rgba(0,64,128,0.25);
        }
        .btn-primary {
            padding: 12px 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            background-color: #003366;
            border-color: #003366;
        }
        .btn-primary:hover {
            background-color: #002347;
            border-color: #002347;
        }
        .btn-secondary {
            padding: 12px 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            background-color: #003366;
            border-color: #003366;
            color: #fff;
        }
        .btn-secondary:hover {
            background-color: #002347;
            border-color: #002347;
            color: #fff;
        }
        .register-section {
            background: #f8f9fa;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
        }
        .register-section h3 {
            color: #003366;
            margin-bottom: 20px;
        }
  </style>
</head>

<body>
  <!-- Navigation -->
  <?php include('includes/header.php');?>
  
  <!-- Blue header section -->
  <div class="contact-header text-center">
        <div class="container">
            <h1>Login</h1>
            <p class="text-white">Welcome Back! Log In to Your Account</p>
        </div>
    </div>
  
  <!-- Page Content -->
  <div class="container">
      
  
      <!-- Login Form -->
      <div class="row justify-content-center">
          <div class="col-lg-5 mb-4">
              <div class="login-form-container">
                  <h3 class="text-center mb-4">Sign In</h3>
                  <form name="login" method="post">
                      <div class="form-group">
                          <label><i class="fas fa-envelope"></i> Email Address</label>
                          <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                      </div>
                      <div class="form-group">
                          <label><i class="fas fa-lock"></i> Password</label>
                          <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                      </div>
                      <div class="text-center">
                          <button type="submit" class="btn btn-primary btn-block" name="submit">Login</button>
                      </div>
                  </form>
              </div>
          </div>
          <div class="col-lg-5 mb-4">
              <div class="register-section">
                  <h3>New Here?</h3>
                  <p class="mb-4">Create an account to get started with Texas News Portal</p>
                  <a href="register.php" class="btn btn-secondary btn-block">Create Account</a>
              </div>
          </div>
      </div>
  </div>

  <!-- Footer -->
  <?php include('includes/footer.php');?>

  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
