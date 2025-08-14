<nav class="navbar fixed-top navbar-expand-lg navbar-light bg-custom shadow-sm">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
            <img src="images/texas-mgmt-id.png" alt="Logo">
        </a>

        <!-- Search Bar -->
        

        <!-- Navbar Toggler -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about-us.php">
                        <i class="fas fa-info-circle"></i> About
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact-us.php">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        <i class="fas fa-user"></i> Login
                    </a>
                </li>
                <div class="search-container">
            <form name="search" action="search.php" method="post">
                <div class="input-group">
                    <input type="text" name="searchtitle" class="form-control search-input" placeholder="Search for news..." required>
                    <div class="input-group-append">
                        <button class="btn btn-search" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
            </ul>
        </div>
    </div>
</nav>

<!-- Add FontAwesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
.navbar {
    padding: 15px 0;
    background: linear-gradient(to right, #ffffff, #f8f9fa);
    transition: all 0.3s ease;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
}

.navbar-brand img {
    max-height: 45px;
    transition: all 0.3s ease;
}

.search-container {
    flex: 0 0 300px; /* Fixed width instead of flex: 1 */
    width: 300px;
    margin: 0 20px;
    position: relative;
}

.search-input {
    width: 100%;
    border-radius: 20px 0 0 20px !important;
    border: 1px solid #e0e0e0;
    padding: 10px 15px;
    transition: all 0.3s ease;
}

@media (max-width: 991px) {
    .search-container {
        flex: 0 0 100%;
        width: 100%;
        max-width: 300px;
        margin: 15px auto;
    }
}

.search-input:focus {
    box-shadow: 0 0 15px rgba(0,123,255,0.1);
    border-color: #003366;
}

.btn-search {
    border-radius: 0 20px 20px 0 !important;
    background:#003366;
    color: white;
    padding: 10px 20px;
    border: none;
    transition: all 0.3s ease;
}

.btn-search:hover {
    background: #003366;
    transform: translateX(2px);
}

.nav-link {
    color: #333 !important;
    font-weight: 500;
    padding: 8px 15px !important;
    margin: 0 5px;
    border-radius: 20px;
    transition: all 0.3s ease;
}

.nav-link:hover {
    color: #003366 !important;
    background: rgba(0,123,255,0.1);
    transform: translateY(-2px);
}

.nav-link i {
    margin-right: 5px;
}

/* Responsive Styles */
@media (max-width: 991px) {
    .search-container {
        order: 3;
        margin: 15px 0;
        max-width: 100%;
    }

    .navbar > .container {
        flex-wrap: wrap;
    }

    .navbar-collapse {
        margin-top: 15px;
    }

    .nav-link {
        text-align: center;
        margin: 5px 0;
    }
}

@media (max-width: 576px) {
    .navbar-brand img {
        max-height: 35px;
    }

    .search-input {
        font-size: 14px;
    }
}

/* Scroll Effect */
.navbar.scrolled {
    padding: 10px 0;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.navbar.scrolled .navbar-brand img {
    max-height: 40px;
}
</style>
<script>
// Scroll Effect
window.addEventListener('scroll', function() {
    if (window.scrollY > 50) {
        document.querySelector('.navbar').classList.add('scrolled');
    } else {
        document.querySelector('.navbar').classList.remove('scrolled');
    }
});
</script>
