<?php 
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News Portal | Category Page</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <style>
        .category-header {
            background: #f8f9fa;
            padding: 30px 0;
            margin-top: 76px;
            margin-bottom: 30px;
        }
        .news-carousel .item {
            padding: 15px;
        }
        .news-card {
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        .news-image {
            height: 250px;
            width: 100%;
            object-fit: cover;
        }
        .news-content {
            padding: 20px;
        }
        .news-title {
            font-size: 1.2rem;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        .news-date {
            color: #666;
            font-size: 0.9rem;
        }
        .owl-nav button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.9) !important;
            width: 40px;
            height: 40px;
            border-radius: 50% !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .owl-prev {
            left: -20px;
        }
        .owl-next {
            right: -20px;
        }
    </style>
</head>
<body>
    <?php include('includes/header.php');?>

    <?php
    if($_GET['catid']!=''){
        $_SESSION['catid']=intval($_GET['catid']);
        $cat_query = mysqli_query($con, "SELECT CategoryName FROM tblcategory WHERE id = '".$_SESSION['catid']."'");
        $cat_name = mysqli_fetch_array($cat_query)['CategoryName'];
    ?>
    
    <div class="category-header">
        <div class="container">
            <h1 class="text-center"><?php echo htmlentities($cat_name);?> News</h1>
        </div>
    </div>

    <div class="container">
        <div class="owl-carousel news-carousel owl-theme">
            <?php
            $query=mysqli_query($con,"SELECT tblposts.id as pid, PostTitle, PostImage, PostingDate 
                FROM tblposts 
                WHERE CategoryId='".$_SESSION['catid']."' AND Is_Active=1 
                ORDER BY id DESC");

            while ($row=mysqli_fetch_array($query)) {
            ?>
            <div class="item">
                <div class="news-card">
                    <img class="news-image" src="admin/postimages/<?php echo htmlentities($row['PostImage']);?>" alt="">
                    <div class="news-content">
                        <h3 class="news-title"><?php echo htmlentities($row['PostTitle']);?></h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="news-date">
                                <i class="far fa-clock"></i> 
                                <?php echo date('M d, Y', strtotime($row['PostingDate']));?>
                            </span>
                            <a href="news-details.php?nid=<?php echo htmlentities($row['pid'])?>" 
                               class="btn btn-primary btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <?php } ?>

    <?php include('includes/footer.php');?>

    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.news-carousel').owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                responsive:{
                    0: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    992: {
                        items: 3
                    }
                }
            });
        });
    </script>
</body>
</html>