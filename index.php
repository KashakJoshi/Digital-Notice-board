<?php include 'config.php'; ?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>College Notice Board</title> 
    <link rel="stylesheet" href="style.css"> 
</head> 
<body> 
    <!-- Navigation Bar --> 
    <nav class="navbar"> 
        <div class="container"> 
            <div class="nav-brand">College Notice Board</div> 
            <ul class="nav-menu"> 
                <li><a href="index.php" class="active">Home</a></li> 
                <li><a href="notices.php">Notices</a></li> 
                <?php if (is_logged_in()): ?> 
                    <li><a href="dashboard.php">Dashboard</a></li> 
                    <li><a href="logout.php">Logout</a></li> 
                <?php else: ?> 
                    <li><a href="login.php">Login</a></li> 
                    <li><a href="register.php">Register</a></li> 
                <?php endif; ?> 
            </ul> 
        </div> 
    </nav> 
 
    <!-- Hero Section --> 
    <section class="hero"> 
        <div class="container"> 
            <h1>Welcome to College Notice Board</h1> 
            <p>Stay updated with the latest notices, events, and announcements</p> 
            <div class="hero-buttons"> 
                <?php if (!is_logged_in()): ?> 
                    <a href="register.php" class="btn btn-primary">Get Started</a> 
                    <a href="notices.php" class="btn btn-secondary">View Notices</a> 
                <?php else: ?> 
                    <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a> 
                <?php endif; ?> 
            </div> 
        </div> 
    </section> 
 
    <!-- Features Section --> 
    <section class="features"> 
        <div class="container"> 
            <h2>Features</h2> 
            <div class="feature-grid"> 
                <div class="feature-card"> 
                    <h3> uc0 u55357  u56546  Latest Notices</h3> 
                    <p>Get instant updates on college notices and announcements</p> 
                </div> 
                <div class="feature-card"> 
                    <h3> uc0 u55356  u57235  Events</h3> 
                    <p>Stay informed about upcoming college events and activities</p> 
                </div> 
                <div class="feature-card"> 
                    <h3> uc0 u55357  u56541  Easy Management</h3> 
                    <p>Create, edit, and manage notices effortlessly</p> 
                </div> 
                <div class="feature-card"> 
                    <h3> uc0 u55357  u56594  Secure</h3> 
                    <p>Your data is protected with industry-standard security</p> 
                </div> 
            </div> 
        </div> 
    </section> 
 
    <!-- Footer --> 
    <footer class="footer"> 
        <div class="container"> 
            <p>&copy; 2025 College Notice Board. All rights reserved.</p> 
            <p>Designed for College Project</p> 
        </div> 
    </footer> 
</body> 
</html> 
