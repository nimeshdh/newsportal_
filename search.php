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
    <title>Search Results</title>
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/modern-business.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .search-results {
            margin-top: 80px;
            padding: 20px 0;
        }
        
        .search-header {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .search-card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            margin-bottom: 20px;
        }

        .search-card:hover {
            transform: translateY(-5px);
        }

        .search-card .card-body {
            padding: 20px;
        }

        .search-card .card-title {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .search-card .card-text {
            color: #666;
            margin-bottom: 15px;
        }

        .search-card .btn-primary {
            background: #007bff;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .search-card .btn-primary:hover {
            background: #0056b3;
            transform: translateX(5px);
        }

        .search-card .card-footer {
            background: none;
            border-top: 1px solid #eee;
            padding: 15px 20px;
        }

        .no-results {
            text-align: center;
            padding: 50px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .pagination {
            margin-top: 30px;
        }

        .pagination .page-link {
            border-radius: 20px;
            margin: 0 5px;
            color: #007bff;
            border: none;
            background: #f8f9fa;
        }

        .pagination .page-link:hover {
            background: #007bff;
            color: white;
        }

        .pagination .disabled .page-link {
            background: #e9ecef;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <?php include('includes/header.php');?>

    <div class="container search-results">
        <div class="search-header">
            <h2>Search Results for "<?php echo htmlentities($st); ?>"</h2>
        </div>

        <div class="row">
            <div class="col-md-8">
                <?php
                if($rowcount==0) {
                    ?>
                    <div class="no-results">
                        <i class="fas fa-search fa-3x mb-3"></i>
                        <h3>No results found</h3>
                        <p>Try different keywords or check your spelling</p>
                    </div>
                    <?php
                } else {
                    while ($row=mysqli_fetch_array($query)) {
                        ?>
                        <div class="card search-card">
                            <div class="card-body">
                                <h2 class="card-title"><?php echo htmlentities($row['posttitle']);?></h2>
                                <p class="card-text">
                                    <i class="fas fa-folder me-2"></i> 
                                    <?php echo htmlentities($row['category']);?>
                                </p>
                                <a href="news-details.php?nid=<?php echo htmlentities($row['pid'])?>" 
                                   class="btn btn-primary">
                                    Read More <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                            <div class="card-footer text-muted">
                                <i class="far fa-clock me-2"></i>
                                Posted on <?php echo htmlentities($row['postingdate']);?>
                            </div>
                        </div>
                        <?php 
                    }
                }
                ?>

                <!-- Pagination section remains the same -->
            </div>
            <?php include('includes/sidebar.php');?>
        </div>
    </div>

    <?php include('includes/footer.php');?>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>