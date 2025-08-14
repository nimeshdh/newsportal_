<footer class="py-5 bg-dark text-white">
    <div class="container">
        <div class="row">
            <!-- About Section -->
            <div class="col-lg-4 mb-4">
                <h5 class="text-uppercase mb-4">About Us</h5>
                <p>Delivering quality news and memories that matter to you. Stay connected with the latest updates and stories.</p>
                <p class="mb-0">© <span id="year"></span> Memory Portal</p>
                <p class="mb-0">Created by Satyam Sapkota</p>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-4 mb-4">
                <h5 class="text-uppercase mb-4">Quick Links</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php" class="text-white">Home</a></li>
                    <li class="mb-2"><a href="about-us.php" class="text-white">About Us</a></li>
                    <li class="mb-2"><a href="contact-us.php" class="text-white">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Information -->
            <div class="col-lg-4 mb-4">
                <h5 class="text-uppercase mb-4">Contact Us</h5>
                <div class="contact-info">
                    <p><i class="fas fa-map-marker-alt me-2"></i> Kathmandu, Nepal</p>
                    <p><i class="fas fa-envelope me-2"></i> <a href="mailto:satyam1sapkota@gmail.com" class="text-white">satyam1sapkota@gmail.com</a></p>
                    <p><i class="fas fa-phone me-2"></i> <a href="tel:+977 9742870682" class="text-white">+977 9742870682</a></p>
                </div>

                <!-- Social Media Links -->
                <div class="social-links mt-4">
                    <a href="https://facebook.com" class="text-white me-3" target="_blank"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="https://twitter.com" class="text-white me-3" target="_blank"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="https://instagram.com" class="text-white me-3" target="_blank"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="https://linkedin.com" class="text-white me-3" target="_blank"><i class="fab fa-linkedin-in fa-lg"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Custom Footer Styles -->
<style>
    
    footer {
        position: relative;
        bottom: 0;
        width: 100%;
        background: linear-gradient(135deg, #003366 0%, #004080 100%);
    }

    footer a {
        text-decoration: none;
        transition: color 0.3s ease;
    }

    footer a:hover {
        color: #17a2b8 !important;
    }

    .social-links a {
        display: inline-block;
        width: 35px;
        height: 35px;
        text-align: center;
        line-height: 35px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .social-links a:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-3px);
    }

    .contact-info p {
        margin-bottom: 0.5rem;
    }

    .contact-info i {
        width: 20px;
    }
</style>

<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>

<!-- FontAwesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>