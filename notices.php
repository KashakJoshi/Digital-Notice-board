<?php  
include 'config.php'; 
 
// Fetch all notices 
$query = "SELECT notices.*, users.username FROM notices  
          INNER JOIN users ON notices.user_id = users.id  
          ORDER BY notices.created_at DESC"; 
$result = mysqli_query($conn, $query); 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>All Notices - College Notice Board</title> 
    <link rel="stylesheet" href="style.css"> 
</head> 
<body> 
    <!-- Navigation Bar --> 
    <nav class="navbar"> 
        <div class="container"> 
            <div class="nav-brand">College Notice Board</div> 
            <ul class="nav-menu"> 
                <li><a href="index.php">Home</a></li> 
                <li><a href="notices.php" class="active">Notices</a></li> 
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
 
    <!-- Notices Section --> 
    <section class="notices-section"> 
        <div class="container"> 
            <h2>All Notices</h2> 
             
            <?php if (mysqli_num_rows($result) > 0): ?> 
                <div class="notice-grid"> 
                    <?php while ($notice = mysqli_fetch_assoc($result)): ?> 
                        <div class="notice-card"> 
                            <span class="notice-badge"><?php echo htmlspecialchars($notice['category']); ?></span> 
                            <h3><?php echo htmlspecialchars($notice['title']); ?></h3> 
                            <p><?php echo htmlspecialchars($notice['content']); ?></p> 
                            <div class="notice-meta"> 
                                <small>By: <?php echo htmlspecialchars($notice['username']); ?></small> 
                                <small><?php echo date('F j, Y', strtotime($notice['created_at'])); ?></small> 
                            </div> 
                        </div> 
                    <?php endwhile; ?> 
                </div> 
            <?php else: ?> 
                <p class="no-data">No notices available at the moment.</p> 
            <?php endif; ?> 
        </div> 
    </section> 
 
    <!-- Footer --> 
    <footer class="footer"> 
        <div class="container"> 
            <p>&copy; 2025 College Notice Board. All rights reserved.</p> 
        </div> 
    </footer> 
</body> 
</html> 
