<?php  
include 'config.php'; 
require_login(); 
 
$error = ''; 
$success = ''; 
 
// Handle notice creation 
if ($_SERVER["REQUEST_METHOD"] == "POST")  { 
    $title = sanitize_input($_POST['title']); 
    $content = sanitize_input($_POST['content']); 
    $category = sanitize_input($_POST['category']); 
    $user_id = $_SESSION['user_id']; 
     
    // Validation 
    if (empty($title) || empty($content) || empty($category))  { 
        $error = "All fields are required!"; 
     } else  { 
        // Insert notice 
        $query = "INSERT INTO notices (title, content, category, user_id) VALUES ('$title', '$content', '$category', $user_id)"; 
         
        if (mysqli_query($conn, $query))  { 
            $success = "Notice created successfully!"; 
            // Redirect after 2 seconds 
            header("refresh:2;url=dashboard.php"); 
         } else  { 
            $error = "Failed to create notice. Please try again."; 
         } 
     } 
 } 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Create Notice - College Notice Board</title> 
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
                <li><a href="dashboard.php">Dashboard</a></li> 
                <li><a href="logout.php">Logout</a></li> 
            </ul> 
        </div> 
    </nav> 
 
    <!-- Create Notice Form --> 
    <section class="form-section"> 
        <div class="form-container"> 
            <h2>Create New Notice</h2> 
             
            <?php if ($error): ?> 
                <div class="alert alert-error"><?php echo $error; ?></div> 
            <?php endif; ?> 
             
            <?php if ($success): ?> 
                <div class="alert alert-success"><?php echo $success; ?></div> 
            <?php endif; ?> 
             
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"> 
                <div class="form-group"> 
                    <label for="title">Title</label> 
                    <input type="text" id="title" name="title" required> 
                </div> 
                 
                <div class="form-group"> 
                    <label for="category">Category</label> 
                    <select id="category" name="category" required> 
                        <option value="">Select Category</option> 
                        <option value="Academic">Academic</option> 
                        <option value="Events">Events</option> 
                        <option value="Exam">Exam</option> 
                        <option value="Sports">Sports</option> 
                        <option value="General">General</option> 
                    </select> 
                </div> 
                 
                <div class="form-group"> 
                    <label for="content">Content</label> 
                    <textarea id="content" name="content" rows="8" required></textarea> 
                </div> 
                 
                <button type="submit" class="btn btn-primary btn-block">Create Notice</button> 
                <a href="dashboard.php" class="btn btn-secondary btn-block">Cancel</a> 
            </form> 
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
