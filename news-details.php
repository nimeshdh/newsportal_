<?php
session_start();
include('includes/config.php');

// Genrating CSRF Token
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['submit'])) {
    // Verifying CSRF Token
    if (!empty($_POST['csrftoken'])) {
        if (hash_equals($_SESSION['token'], $_POST['csrftoken'])) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $comment = $_POST['comment'];
            $postid = intval($_GET['nid']);
            $st1 = '0';
            $query = mysqli_query($con, "insert into tblcomments(postId,name,email,comment,status) values('$postid','$name','$email','$comment','$st1')");
            if ($query):
                echo "<script>alert('comment successfully submit. Comment will be display after admin review ');</script>";
                unset($_SESSION['token']);
            else :
                echo "<script>alert('Something went wrong. Please try again.');</script>";

            endif;

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Portal | News Details</title>

    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <link href="css/modern-business.css" rel="stylesheet">

    <style>
        .post-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .post-meta {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .post-category {
            color: #007bff;
            text-decoration: none;
        }

        .post-category:hover {
            text-decoration: underline;
        }

        .featured-image {
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: cover;
            border-radius: 0.25rem;
            margin-bottom: 1.5rem;
        }

        .post-details {
            font-size: 1.1rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .comment-form {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: #f8f9fa;
            border-radius: 0.25rem;
        }

        .comment-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .comment-list {
            margin-top: 2rem;
        }

        .comment {
            margin-bottom: 1.5rem;
            padding: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 0.25rem;
        }

        .comment-author {
            font-weight: bold;
            margin-right: 0.5rem;
        }

        .comment-date {
            font-size: 0.875rem;
            color: #6c757d;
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

    <?php include('includes/header.php'); ?>

    <div class="container">

        <div class="row" style="margin-top: 4%">

            <div class="col-lg-8">

                <?php
                $pid = intval($_GET['nid']);
                $query = mysqli_query($con, "select tblposts.PostTitle as posttitle,tblposts.PostImage,tblcategory.CategoryName as category,tblcategory.id as cid,tblsubcategory.Subcategory as subcategory,tblposts.PostDetails as postdetails,tblposts.PostingDate as postingdate,tblposts.PostUrl as url from tblposts left join tblcategory on tblcategory.id=tblposts.CategoryId left join  tblsubcategory on  tblsubcategory.SubCategoryId=tblposts.SubCategoryId where tblposts.id='$pid'");
                while ($row = mysqli_fetch_array($query)) {
                ?>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h2 class="post-title"><?php echo htmlentities($row['posttitle']); ?></h2>

                            <p class="post-meta">
                                <b>Category :</b>
                                <a href="category.php?catid=<?php echo htmlentities($row['cid']) ?>" class="post-category">
                                    <?php echo htmlentities($row['category']); ?>
                                </a>
                                |
                                <b>Sub Category :</b>
                                <?php echo htmlentities($row['subcategory']); ?>
                                <b> Posted on </b>
                                <?php echo htmlentities($row['postingdate']); ?>
                            </p>

                <style>
                    .post-title {
                        font-size: 2.5rem;
                        font-weight: bold;
                        margin-bottom: 1rem;
                        color: white;
                        background: #003366;
                        padding: 1rem;
                        border-radius: 8px;
                    }

                    .post-meta {
                        font-size: 1rem;
                        color: #4a5568;
                        margin: 1rem 0;
                        padding: 0.5rem 0;
                    }

                    .post-meta b {
                        color: #003366;
                    }

                    .post-category {
                        color: #003366;
                        text-decoration: none;
                        border-bottom: 1px dotted #003366;
                    }

                    .post-category:hover {
                        color: #004080;
                        text-decoration: none;
                    }
                </style>
                            <hr>

                            <img class="img-fluid rounded featured-image" src="admin/postimages/<?php echo htmlentities($row['PostImage']); ?>" alt="<?php echo htmlentities($row['posttitle']); ?>">

                            <p class="post-details"><?php
                                                    $pt = $row['postdetails'];
                                                    echo (substr($pt, 0)); ?></p>

                        </div>
                        <div class="card-footer text-muted">
                            </div>
                    </div>
                <?php } ?>

                <div class="card my-4 comment-box-container">
                    <h5 class="card-header comment-title">
                        <i class="fas fa-comments me-3"></i>Join the Discussion
                    </h5>
                    <div class="card-body comment-form">
                        <form name="Comment" method="post">
                            <input type="hidden" name="csrftoken" value="<?php echo htmlentities($_SESSION['token']); ?>" />
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user me-1"></i></span>
                                        <input type="text" name="name" class="form-control custom-input" placeholder="Your Name" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope me-1"></i></span>
                                        <input type="email" name="email" class="form-control custom-input" placeholder="Your Email" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-comment-dots me-1"></i></span>
                                    <textarea class="form-control custom-input" name="comment" rows="3" placeholder="Share your thoughts..." required></textarea>
                                </div>
                            </div>
                            <button type="submit" class="btn custom-btn" name="submit">
                                <i class="fas fa-paper-plane me-2"></i>Post Comment
                            </button>
                        </form>
                    </div>
                </div>

                <style>
                    .comment-box-container {
                        border: none;
                        box-shadow: 0 4px 12px rgba(0, 51, 102, 0.1);
                        border-radius: 12px;
                        overflow: hidden;
                        margin: 2rem 0;
                    }

                    .card-header.comment-title {
                        background: linear-gradient(135deg, #003366 0%, #004080 100%);
                        color: white;
                        padding: 0.8rem 1.2rem;
                        font-size: 1rem;
                        border: none;
                        margin-bottom: 0;
                        margin-left: 10px;
                    }

                    .comment-form {
                        background-color: #f8f9fa;
                        padding: 1.2rem;
                        margin-top: 0;
                    }

                    .input-group {
                        margin-bottom: 1rem;
                    }

                    .input-group-text {
                        background: #003366;
                        color: white;
                        border: none;
                        padding: 0.6rem 1rem;
                        width: 42px;
                        display: flex;
                        justify-content: center;
                    }

                    .custom-input {
                        border: 1px solid #e0e0e0;
                        padding: 0.6rem;
                        transition: all 0.3s ease;
                    }

                    textarea.custom-input {
                        min-height: 70px;
                        max-height: 120px;
                        resize: vertical;
                    }

                    .custom-btn {
                        margin-top: 0.5rem;
                        background: #003366;
                        color: white;
                    }
                </style>

                <div class="comments-section">
                    <h4 class="mb-4"><i class="fas fa-comments me-2"></i>Comments</h4>
                    <?php
                    $sts = 1;
                    $query = mysqli_query($con, "select name,comment,postingDate from tblcomments where postId='$pid' and status='$sts'");
                    if(mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_array($query)) {
                    ?>
                        <div class="comment-card mb-3">
                            <div class="d-flex align-items-start">
                                <div class="comment-avatar">
                                    <img src="images/usericon.png" alt="User" class="rounded-circle">
                                </div>
                                <div class="comment-content ms-3">
                                    <div class="comment-header">
                                        <h6 class="mb-1"><?php echo htmlentities($row['name']); ?></h6>
                                        <small class="text-muted">
                                            <i class="far fa-clock me-1"></i>
                                            <?php echo date('M d, Y h:i A', strtotime($row['postingDate'])); ?>
                                        </small>
                                    </div>
                                    <p class="mb-0"><?php echo htmlentities($row['comment']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php 
                        }
                    } else {
                        echo '<div class="text-center text-muted">No comments yet. Be the first to comment!</div>';
                    }
                    ?>
                </div>

                <style>
                    .comments-section {
                        margin-top: 2rem;
                    }

                    .comments-section h4 {
                        color: #003366;
                        font-size: 1.4rem;
                        margin-bottom: 1.5rem;
                    }

                    .comment-card {
                        background: #fff;
                        border-radius: 10px;
                        padding: 1.2rem;
                        box-shadow: 0 4px 15px rgba(0, 51, 102, 0.08);
                        transition: all 0.3s ease;
                        border: 1px solid rgba(0, 51, 102, 0.05);
                        margin-bottom: 1rem;
                    }
                    
                    .comment-card:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 6px 18px rgba(0, 51, 102, 0.12);
                    }
                    
                    .comment-avatar img {
                        width: 35px;
                        height: 35px;
                        object-fit: cover;
                        border-radius: 50%;
                        box-shadow: 0 2px 6px rgba(0, 51, 102, 0.15);
                    }
                    
                    .comment-header {
                        margin-bottom: 0.6rem;
                        padding-bottom: 0.4rem;
                        border-bottom: 1px solid rgba(0, 51, 102, 0.08);
                    }

                    .comment-header h6 {
                        color: #003366;
                        font-weight: 600;
                    }
                    
                    .comment-content {
                        flex: 1;
                        padding: 0.3rem 0;
                        color: #4a5568;
                        line-height: 1.5;
                    }
                </style>

            </div>

            
        </div>
        </div>

        <!-- Categories Section -->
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
        </div>

        <!-- Add required CSS and JS -->
        <head>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
        </head>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
        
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

    <?php include('includes/footer.php'); ?>

    <!-- Scripts -->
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
                responsive:{
                    0: { items: 1 },
                    576: { items: 2 },
                    768: { items: 3 },
                    992: { items: 4 }
                }
            });
        });
    </script>
</body>

</html>