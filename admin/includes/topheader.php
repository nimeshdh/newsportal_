<div class="topbar">
    <!-- LOGO -->
    <div class="topbar-left">
        <a href="index.html" class="logo">
            <span>PORTAL</span>
            <i class="mdi mdi-layers"></i>
        </a>
    </div>

    <!-- Button mobile view to collapse sidebar menu -->
    <div class="navbar navbar-default" role="navigation">
        <div class="container">

            <!-- Navbar-left -->
            <ul class="nav navbar-nav navbar-left">
                <li>
                    <button class="button-menu-mobile open-left waves-effect">
                        <i class="mdi mdi-menu"></i>
                    </button>
                </li>
            </ul>

            <!-- Right(Notification and User Profile) -->
            <ul class="nav navbar-nav navbar-right">
                <!-- Notification Dropdown -->
                <li class="dropdown notification-list">
                    <a class="dropdown-toggle waves-effect" data-toggle="dropdown" href="#" aria-expanded="false">
                        <i class="mdi mdi-bell-outline"></i>
                        <span class="badge badge-pill badge-danger">3</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right dropdown-lg">
                        <!-- Notification item -->
                        <li class="dropdown-item">
                            <a href="#">
                                <i class="mdi mdi-alert-circle-outline"></i>
                                <span>New order received</span>
                                <span class="text-muted">2 min ago</span>
                            </a>
                        </li>
                        <!-- Notification item -->
                        <li class="dropdown-item">
                            <a href="#">
                                <i class="mdi mdi-account-plus"></i>
                                <span>New user registered</span>
                                <span class="text-muted">5 min ago</span>
                            </a>
                        </li>
                        <!-- Notification item -->
                        <li class="dropdown-item">
                            <a href="#">
                                <i class="mdi mdi-alert"></i>
                                <span>Server alert</span>
                                <span class="text-muted">10 min ago</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- User Profile Dropdown -->
                <li class="dropdown user-box">
                    <a href="" class="dropdown-toggle waves-effect user-link" data-toggle="dropdown" aria-expanded="true">
                        <img src="assets/images/users/avatar-1.jpg" alt="user-img" class="img-circle user-img">
                    </a>

                    <ul class="dropdown-menu dropdown-menu-right arrow-dropdown-menu arrow-menu-right user-list notify-list">
                        <li>
                            <h5>Hi, Admin</h5>
                        </li>
                        <li><a href="profile.html"><i class="ti-user m-r-5"></i> Profile</a></li>
                        <li><a href="change-password.php"><i class="ti-settings m-r-5"></i> Change Password</a></li>
                        <li><a href="logout.php"><i class="ti-power-off m-r-5"></i> Logout</a></li>
                    </ul>
                </li>
            </ul> <!-- end navbar-right -->

        </div><!-- end container -->
    </div><!-- end navbar -->
</div>

<!-- Custom CSS for the header -->
<style>
    .topbar {
        background-color: #007bff;
        padding: 0 20px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .topbar-left .logo {
        color: #fff;
        font-size: 24px;
        font-weight: 600;
        text-decoration: none;
    }

    .topbar-left .logo i {
        margin-left: 10px;
        font-size: 20px;
    }

    .navbar-default {
        background-color: transparent;
        border: none;
        margin: 0;
    }

    .navbar-nav {
        display: flex;
        align-items: center;
    }

    .navbar-nav li {
        list-style: none;
        margin: 0 10px;
    }

    .navbar-nav li a {
        color: #fff;
        text-decoration: none;
        font-size: 16px;
    }

    .navbar-nav li a:hover {
        color: #ffc107;
    }

    .button-menu-mobile {
        background: none;
        border: none;
        color: #fff;
        font-size: 24px;
        cursor: pointer;
    }

    .dropdown-menu {
        border: none;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 5px;
    }

    .dropdown-item {
        padding: 10px 20px;
        color: #333;
        text-decoration: none;
        display: block;
    }

    .dropdown-item:hover {
        background-color: #f8f9fa;
    }

    .user-img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
    }

    .badge {
        position: absolute;
        top: -5px;
        right: -5px;
        font-size: 10px;
        padding: 3px 6px;
    }

    .notification-list .dropdown-menu {
        width: 300px;
        padding: 10px;
    }

    .notification-list .dropdown-item {
        display: flex;
        align-items: center;
        padding: 10px;
    }

    .notification-list .dropdown-item i {
        margin-right: 10px;
        font-size: 18px;
    }

    .notification-list .dropdown-item span {
        flex: 1;
    }

    .notification-list .dropdown-item .text-muted {
        font-size: 12px;
        color: #6c757d;
    }
</style>