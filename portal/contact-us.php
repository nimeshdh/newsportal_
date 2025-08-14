<?php
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Portal | Contact Us</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/modern-business.css" rel="stylesheet">
</head>

<body>

    <!-- Navigation -->
    <?php include('includes/header.php'); ?>

    <!-- Page Content -->
    <div class="container mt-5">

        <?php 
        $pagetype = 'contactus';
        $query = mysqli_query($con, "SELECT PageTitle, Description FROM tblpages WHERE PageName='$pagetype'");
        while ($row = mysqli_fetch_array($query)) {
        ?>
            <div class="jumbotron jumbotron-fluid text-center">
                <div class="container">
                    <h1 class="display-4"><?php echo htmlentities($row['PageTitle']); ?></h1>
                </div>
            </div>

            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="index.php">Home</a>
                </li>
                <li class="breadcrumb-item active">Contact</li>
            </ol>

            <!-- Intro Content -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card mb-4">
                        <img class="card-img-top" src="assets/images/contact-header.jpg" alt="Contact Us">
                        <div class="card-body">
                            <p class="card-text"><?php echo $row['Description']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
        <?php } ?>

    </div>
    <!-- /.container -->

    <!-- Footer -->
    <?php include('includes/footer.php'); ?>

    <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>

</html>
