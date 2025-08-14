<?php 
session_start();
include('includes/config.php');

// Pagination setup
if (isset($_GET['pageno'])) {
    $pageno = $_GET['pageno'];
} else {
    $pageno = 1;
}
$no_of_records_per_page = 8;
$offset = ($pageno-1) * $no_of_records_per_page;

// Get total pages
$total_pages_sql = "SELECT COUNT(*) FROM tblposts";
$result = mysqli_query($con,$total_pages_sql);
$total_rows = mysqli_fetch_array($result)[0];
$total_pages = ceil($total_rows / $no_of_records_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>News Portal</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    
    <style>
        body{
        width: 100% ;
        margin: 20px;
        overflow-x: hidden;
        }
        .navbar{
            top: 0;
    left: 0;
    width: 100%;
    position: fixed;
        }
        
        .main-content {
            display: flex;
            gap: 20px;
            padding: 20px 0;
            
        }
        
        .left-section {
            flex: 2;
            background: red;
            min-height: 500px;
            border-radius: 8px;
            overflow: hidden;
            position: relative;
        }
        .right-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .top-news, .secondary-news {
            background: #f0f0f0;
            padding: 20px;
            border-radius: 8px;
        }
        .news-title {
            font-size: 24px;
            margin-bottom: 15px;
        }
        .news-item {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
            display: flex;
            gap: 15px;
            align-items: start;
        }
        .news-thumbnail {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 4px;
        }
        .news-content {
            flex: 1;
        }
        .news-content h5 {
            margin: 0 0 5px 0;
            font-size: 16px;
            line-height: 1.4;
        }
        .news-content a {
            color: #333;
            text-decoration: none;
        }
        .news-content a:hover {
            color: #007bff;
        }
        .news-item:last-child {
            border-bottom: none;
        }
        .featured-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .featured-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
        }
        .contact-header {
            background: linear-gradient(135deg, #003366 0%, #004080 100%);
            padding: 20px 0;
            margin-bottom: 20px;
        }
        .contact-header h1 {
            color: #fff;
            font-size: 2rem;
            font-weight: 700;
        }
        .pagination .page-item.active .page-link {
    background-color: #003366 !important; /* Change to your desired color */
    border-color: #003366 !important;
    color: white !important;
}
.pagination .page-link:hover {
    background-color: #001a33 !important; /* Darker shade on hover */
    color: white !important;
}
h3.news-title {
    background-color: #003366;
    padding: 20px ;
    color: #fff;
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

        @media (max-width: 768px) {
            .main-content {
                flex-direction: column;
            }
            .left-section {
                min-height: 300px;
            }
        }
        .news-header {
            
            font-size: 34px;
            font-weight: bold;
            display: flex;
            align-items: center;
            
        }
        .news-header .news {
            color: #003366;
            font-weight: 900;
            margin-right: 5px;
            font-size: 60px;
            
            
        }
        .news-header .world {
            color: black;
            font-weight: 700;
            margin: 0px;
            font-size: 20px;
        }
        .underline {
            height: 3px;
            background-color: black;
            
            
            border-bottom: 3px solid black;
            width: 100%;
            margin: 0px;
        }
    </style>
</head>
<body>
    <?php include('includes/header.php');?>

    <div class="welcome-section">
    
       
    </div>

    <div class="container">
    <div class="news-header">
        <span class="news">NEWS</span>
        <span class="world">TEXAS</span>
    </div>
    <div class="underline"></div>
        <div class="main-content">
            <div class="left-section">
                <?php
                $featured_query = mysqli_query($con, "SELECT * FROM tblposts WHERE Is_Active=1 ORDER BY id DESC LIMIT 1");
                if($featured = mysqli_fetch_array($featured_query)) {
                ?>
                <img src="admin/postimages/<?php echo htmlentities($featured['PostImage']);?>" class="featured-image" alt="">
                <div class="featured-content">
                    <h2><?php echo htmlentities($featured['PostTitle']);?></h2>
                    <p><?php echo substr(strip_tags($featured['PostDetails']), 0, 200);?>...</p>
                    <a href="news-details.php?nid=<?php echo htmlentities($featured['id'])?>" class="btn btn-light">Read More</a>
                </div>
                <?php } ?>
            </div>

            <div class="right-section">
                
                                <div class="top-news">
                                    <h3 class="news-title">TOP NEWS</h3>
                                    <?php
                                    $top_news_query = mysqli_query($con, "SELECT * FROM tblposts WHERE Is_Active=1 ORDER BY id DESC LIMIT 3");
                                    while($news = mysqli_fetch_array($top_news_query)) {
                                    ?>
                                    <div class="news-item">
                                        <img src="admin/postimages/<?php echo htmlentities($news['PostImage']);?>" class="news-thumbnail" alt="">
                                        <div class="news-content">
                                            <h5><a href="news-details.php?nid=<?php echo htmlentities($news['id'])?>"><?php echo htmlentities($news['PostTitle']);?></a></h5>
                                            <small><?php echo date('M d, Y', strtotime($news['PostingDate']));?></small>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
                                
                                <div class="secondary-news">
                                    <h3 class="news-title">SECONDARY TOP NEWS</h3>
                                    <?php
                                    $secondary_news_query = mysqli_query($con, "SELECT * FROM tblposts WHERE Is_Active=1 ORDER BY PostingDate DESC LIMIT 3,3");
                                    while($sec_news = mysqli_fetch_array($secondary_news_query)) {
                                    ?>
                                    <div class="news-item">
                                        <img src="admin/postimages/<?php echo htmlentities($sec_news['PostImage']);?>" class="news-thumbnail" alt="">
                                        <div class="news-content">
                                            <h5><a href="news-details.php?nid=<?php echo htmlentities($sec_news['id'])?>"><?php echo htmlentities($sec_news['PostTitle']);?></a></h5>
                                            <small><?php echo date('M d, Y', strtotime($sec_news['PostingDate']));?></small>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>
            </div>
        </div>
    </div>

    
        </div> <!-- end of main-content -->
    
    <div class="category-section">
        <div class="container">
        <div class="contact-header text-center">
            <div class="container">
                <h1>Categories</h1>
            </div>
        </div>
        <div class="owl-carousel category-carousel owl-theme">
            <?php
            $category_query = mysqli_query($con, "SELECT tblcategory.*, COUNT(tblposts.id) as post_count 
                FROM tblcategory 
                LEFT JOIN tblposts ON tblcategory.id = tblposts.CategoryId 
                WHERE tblcategory.Is_Active = 1 
                GROUP BY tblcategory.id");
            
            if (mysqli_num_rows($category_query) > 0) {
                while($category = mysqli_fetch_array($category_query)) {
                    // Set specific image for Sports category
                    if (strtolower($category['CategoryName']) == 'sports') {
                        $bgImage = 'images/basketball.jpg';
                    } elseif (strtolower($category['CategoryName']) == 'conferences') {
                        $bgImage = 'images/Conference.jpg';
                    } elseif (strtolower($category['CategoryName']) == 'programs') {
                        $bgImage = 'images/programs.jpg';
                    } elseif (strtolower($category['CategoryName']) == 'collaboration') {
                        $bgImage = 'images/collaboration.jpg';
                    } elseif (strtolower($category['CategoryName']) == 'events') {
                        $bgImage = 'images/events.jpg';
                    } elseif (strtolower($category['CategoryName']) == 'esports') {
                        $bgImage = 'images/esports.jpg';
                    } else {
                        $bgImage = !empty($category['CategoryImage']) ?
                            '/admin/categoryimages/' . htmlentities($category['CategoryImage']) :
                            'images/default-category.jpg';
                    }
            ?>
            <div class="item">
                <a href="category.php?catid=<?php echo htmlentities($category['id'])?>" 
                   class="category-card" 
                   style="background: linear-gradient(rgba(0, 51, 102, 0.7), rgba(0, 51, 102, 0.7)), 
                          url('<?php echo $bgImage; ?>');">
                    <h3 class="category-title"><?php echo htmlentities($category['CategoryName']);?></h3>
                    <span class="post-count">
                        <i class="fas fa-newspaper"></i>
                        <?php echo $category['post_count'];?> Articles
                    </span>
                </a>
            </div>
            <?php 
                }
            } else {
                echo '<div class="alert alert-info">No categories found.</div>';
            } 
            ?>
        </div>
    </div>

    <style>
        .category-card {
            display: block;
            padding: 30px 20px;
            background-size: cover !important;
            background-position: center !important;
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            transition: transform 0.3s ease;
            margin: 10px;
        
            min-height: 200px;
        }

        .category-card:hover {
            transform: translateY(-5px);
            color: #fff;
            text-decoration: none;
        }
    </style>
         
    
    
    <div class="container mt-5" >
    <div class="contact-header text-center">
        <div class="container">
            <h1>Latest News</h1>
            </div>
    </div>
        
        <?php
        $latest_news_query = mysqli_query($con, "SELECT tblposts.id as pid, tblposts.PostTitle as posttitle, 
            tblposts.PostImage, tblposts.PostDetails as postdetails, tblposts.PostingDate as postingdate, 
            tblcategory.CategoryName as category FROM tblposts 
            LEFT JOIN tblcategory ON tblposts.CategoryId=tblcategory.id 
            WHERE tblposts.Is_Active=1 ORDER BY tblposts.id DESC LIMIT $offset, $no_of_records_per_page");
        
        $counter = 0;
        while($row = mysqli_fetch_array($latest_news_query)) {
            if($counter % 3 == 0) {
                echo '<div class="row mb-4">';
                
                ?>
                <div class="col-md-8">
                    <div class="card h-100">
                        <img class="card-img-top" src="admin/postimages/<?php echo htmlentities($row['PostImage']);?>" 
                             alt="<?php echo htmlentities($row['posttitle']);?>" style="height: 400px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2"><?php echo htmlentities($row['category']);?></span>
                            <h4 class="card-title">
                                <a href="news-details.php?nid=<?php echo htmlentities($row['pid'])?>" class="text-dark">
                                    <?php echo htmlentities($row['posttitle']);?>
                                </a>
                            </h4>
                            <p class="card-text"><?php echo substr(strip_tags($row['postdetails']), 0, 150);?>...</p>
                            <small class="text-muted"><?php echo date('M d, Y', strtotime($row['postingdate']));?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
            <?php
            } else {
               
                ?>
                <div class="card mb-3">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="admin/postimages/<?php echo htmlentities($row['PostImage']);?>" 
                                 class="img-fluid h-100" style="object-fit: cover;" alt="<?php echo htmlentities($row['posttitle']);?>">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body">
                                <span class="badge bg-primary mb-2"><?php echo htmlentities($row['category']);?></span>
                                <h6 class="card-title">
                                    <a href="news-details.php?nid=<?php echo htmlentities($row['pid'])?>" class="text-dark">
                                        <?php echo htmlentities($row['posttitle']);?>
                                    </a>
                                </h6>
                                <small class="text-muted"><?php echo date('M d, Y', strtotime($row['postingdate']));?></small>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
            
            if($counter % 3 == 2) {
                echo '</div></div>';
            }
            $counter++;
        }
        
        
        if($counter % 3 != 0) {
            echo '</div></div>';
        }
        ?>

        <!-- Pagination -->
        <ul class="pagination justify-content-center mb-4">
            <li class="page-item <?php if($pageno <= 1){ echo 'disabled'; } ?>">
                <a class="page-link" href="<?php if($pageno <= 1){ echo '#'; } else { echo "?pageno=".($pageno - 1); } ?>">Previous</a>
            </li>
            <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?php if($pageno == $i) echo 'active'; ?>">
                <a class="page-link" href="?pageno=<?php echo $i; ?>"><?php echo $i; ?></a>
            </li>
            <?php endfor; ?>
            <li class="page-item <?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
                <a class="page-link" href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo "?pageno=".($pageno + 1); } ?>">Next</a>
            </li>
        </ul>
    </div>

    <?php include('includes/footer.php');?>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
   
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.category-carousel').owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 4000,
                autoplayHoverPause: true,
                animateOut: 'fadeOut',
                animateIn: 'fadeIn',
                responsive:{
                    0: {
                        items: 1
                    },
                    576: {
                        items: 2
                    },
                    768: {
                        items: 3
                    },
                    992: {
                        items: 4
                    }
                }
            });
        });
    </script>
</body>
</html>