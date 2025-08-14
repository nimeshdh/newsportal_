<?php
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="About Modern Business - A modern and responsive template for your business.">
  <meta name="author" content="Start Bootstrap">

  <title>About Us</title>

  <!-- Bootstrap core CSS -->
  <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom styles for this template -->
  <link href="css/modern-business.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      color: #333;
    }

    .navbar {
      
      top: 0;
    left: 0;
    width: 100%;
    position: fixed;
    }

    
    .nav-link {
      color: #fff !important;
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
            width:100%;
        }
        .contact-header h1 {
            color: #fff;
            font-size: 3rem;
            font-weight: 700;
        }

    .card {
      border: none;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .card:hover {
      transform: translateY(-10px);
    }

    .card-title {
      font-weight: 600;
      color: #003366;
    }

    .card-subtitle {
      color: #6c757d;
    }

    .card-text {
      color: #555;
    }

    .footer {
      background-color: #007bff;
      color: #fff;
    }

    .footer a {
      color: #ffc107;
    }

    .footer a:hover {
      color: #fff;
    }

    .img-fluid {
      border-radius: 10px;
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
  </style>
</head>

<body>
 

   <!-- Navigation -->
   <?php include('includes/header.php');?>

   <div class="contact-header text-center">
        <div class="container">
            <h1>About US</h1>
            <p class="text-white">Who we are!</p>
        </div>
    </div>

  <!-- Page Content -->
  <div class="container">

  
    

    
    <!-- Intro Content -->
    <div class="row">
      <div class="col-lg-6">
        <img class="img-fluid rounded mb-4" src="images\texas-mgmt-id.png" alt="About Us">
      </div>
      <div class="col-lg-6">
        <h2>Welcome to Texas News Portal</h2>
        <p>Hey there! This is our very own student-run news portal, built by students, for students. We cover everything happening on campus—events, achievements, stories, and even those little things that make college life exciting. Our team works hard to bring you fresh content, from interviews with students and faculty to behind-the-scenes looks at college events.</p>
  
        <p>Stay tuned, get involved, and let’s make this platform the ultimate hub for campus news!</p>
        <a href="contact-us.php" class="btn btn-primary">Get in Touch</a>
      </div>
    </div>
    <!-- /.row -->

    <!-- Team Members -->
    <h2 class="mt-5">Our Team</h2>

    <div class="row">
      <div class="col-lg-3 mb-4">
        <div class="card h-100 text-center">
          <img class="card-img-top" src="\portal\images\a (2).jpg" alt="Team Member">
          <div class="card-body">
            <h4 class="card-title">Aditi Bhattarai</h4>
            <h6 class="card-subtitle mb-2 text-muted">Creative Director</h6>
            <p class="card-text">Aditi is the creative force behind our website's design and user experience. She focuses on creating an intuitive and visually engaging platform, enhancing the user experience.</p>
          </div>
          <div class="card-footer">
            <a href="mailto:aditi.bhattarai0390@gmail.com" class="footer-link">aditi.bhattarai0390@gmail.com</a>
            <a href="https://www.linkedin.com/in/profile-url" target="_blank" class="footer-link">
                <i class="fab fa-linkedin"></i>
            </a>
          </div>
        </div>
      </div>
      <div class="col-lg-3 mb-4">
        <div class="card h-100 text-center">
          <img class="card-img-top" src="images/me.jpg" style="" alt="Team Member">
          <div class="card-body">
            <h4 class="card-title">Satyam Sapkota</h4>
            <h6 class="card-subtitle mb-2 text-muted">Lead Developer</h6>
            <p class="card-text">Satyam is the technical architect behind our news portal. With his expertise in web development, he leads the development and ensures the platform's reliability and performance.</p>
          </div>
          <div class="card-footer">
            <a href="mailto:satyam1sapkota@gmail.com" class="footer-link">satyam1sapkota@gmail.com</a>
            <a href="https://www.linkedin.com/in/profile-url" target="_blank" class="footer-link">
                <i class="fab fa-linkedin"></i>
            </a> 
  </div>
        </div>
      </div>
      <div class="col-lg-3 mb-4">
        <div class="card h-100 text-center">
          
          
          <!-- After -->
          <img class="card-img-top" src="images/bibas.jpg" alt="Team Member">
          <div class="card-body">
            <h4 class="card-title">Bibas Pokhrel</h4>
            <h6 class="card-subtitle mb-2 text-muted">Project Coordinator</h6>
            <p class="card-text">Bibas leads our presentations and coordinating key project activities. His ability to effectively communicate our vision and manage project flow is instrumental in our team's success.</p>
          </div>
          <div class="card-footer">
            <a href="mailto:jane@example.com" class="footer-link">bibaspokhreal178@gmail.com</a>
            <a href="https://www.linkedin.com/in/profile-url" target="_blank" class="footer-link">
                <i class="fab fa-linkedin"></i>
            </a> 
          </div>
        </div>
      </div>
      <div class="col-lg-3 mb-4">
        <div class="card h-100 text-center">
          <img class="card-img-top" src="images/n.jpg" style="" alt="Team Member">
          <div class="card-body">
            <h4 class="card-title">Nimesh Dhakal</h4>
            <h6 class="card-subtitle mb-2 text-muted">Editorial Manager</h6>
            <p class="card-text">Nimesh is responsible for curating and managing the content on our news portal. He ensures that our readers receive accurate, relevant, and engaging information.</p>
          </div>
          <div class="card-footer">
            <a href="mailto:nimeshdhakal508@gmail.com" class="footer-link">nimeshdhakal508@gmail.com</a>
            <a href="https://www.linkedin.com/in/profile-url" target="_blank" class="footer-link">
                <i class="fab fa-linkedin"></i>
            </a> 
          </div>
        </div>
      </div>
      
    </div>
    <!-- /.row -->
    
    <!-- /.row -->

  </div>
  <!-- /.container -->

   <!-- Footer -->
 <?php include('includes/footer.php');?>

  <!-- Bootstrap core JavaScript -->
  <script src="vendor/jquery/jquery.min.js"></script>
  <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<style>
    .card-img-top {
        width: 150px;  /* reduced from 200px */
        height: 150px; /* reduced from 200px */
        border-radius: 50%;
        object-fit: cover;
        margin: 15px auto 0; /* reduced top margin */
        border: 3px solid #003366;
    }

    .card {
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
        padding: 15px 10px; /* adjusted padding */
    }

    .card-body {
        padding: 1rem 0.5rem; /* reduced padding */
    }

    .card-text {
        font-size: 0.9rem; /* smaller text */
        margin-bottom: 0.5rem; /* reduced bottom margin */
    }

    .card-footer {
        padding: 0.5rem; /* reduced padding */
        background: none;
        border-top: none;
    }

    .card-footer a {
        font-size: 0.7rem; /* smaller email text */
    }
    .card-footer .footer-link {
    display: inline-block;
    margin-right: 5px; /* Add some spacing between the links */
    color: #003366;
}

/* Optional: Adjust icon size and spacing */
.card-footer .footer-link i {
    font-size: 2em; /* Adjust icon size as needed */
}
</style>
