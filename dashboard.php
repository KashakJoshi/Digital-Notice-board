<?php  
include 'config.php'; 
require_login(); // Ensure user is logged in 
 
// Fetch user's notices 
$user_id = $_SESSION['user_id']; 
$query = "SELECT * FROM notices WHERE user_id = $user_id ORDER BY created_at DESC"; 
$result = mysqli_query($conn, $query); 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Dashboard - College Notice Board</title> 
    <link rel="stylesheet" href="style.css"> 
</head> 
<body> 
    <!-- Navigation Bar --> 
    <nav class="navbar"> 
        <div class="container"> 
            <div class="nav-brand">College Notice Board</div> 
            <ul class="nav-menu"> 
                <li><a href="index.php">Home</a></li> 
                <li><a href="notices.php">Notices</a></li> 
                <li><a href="dashboard.php" class="active">Dashboard</a></li> 
                <li><a href="logout.php">Logout</a></li> 
            </ul> 
        </div> 
    </nav> 
 
    <!-- Dashboard Section --> 
    <section class="dashboard"> 
        <div class="container"> 
            <div class="dashboard-header"> 
                <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2> 
                <a href="create_notice.php" class="btn btn-primary">Create New Notice</a> 
            </div> 
 
            <h3>Your Notices</h3> 
             
            <?php if (mysqli_num_rows($result) > 0): ?> 
                <div class="notice-list"> 
                    <?php while ($notice = mysqli_fetch_assoc($result)): ?> 
                        <div class="notice-item"> 
                            <div class="notice-content"> 
                                <h4><?php echo htmlspecialchars($notice['title']); ?></h4> 
                                <span class="notice-category"><?php echo htmlspecialchars($notice['category']); ?></span> 
                                <p><?php echo substr(htmlspecialchars($notice['content']), 0, 150); ?>...</p> 
                                <small>Posted on: <?php echo date('F j, Y', strtotime($notice['created_at'])); ?></small> 
                            </div> 
                            <div class="notice-actions"> 
                                <a href="edit_notice.php?id=<?php echo $notice['id']; ?>" class="btn btn-small btn-secondary">Edit</a> 
                                <a href="delete_notice.php?id=<?php echo $notice['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure you want to delete this notice?')">Delete</a> 
                            </div> 
                        </div> 
                    <?php endwhile; ?> 
                </div> 
            <?php else: ?> 
                <p class="no-data">You haven't created any notices yet. <a href="create_notice.php">Create one now!</a></p> 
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
