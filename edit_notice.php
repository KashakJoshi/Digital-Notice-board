<?php  
include 'config.php'; 
require_login(); 
 
$error = ''; 
$success = ''; 
$notice_id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$user_id = $_SESSION['user_id']; 
 
// Fetch notice data 
$query = "SELECT * FROM notices WHERE id = $notice_id AND user_id = $user_id"; 
$result = mysqli_query($conn, $query); 
 
if (mysqli_num_rows($result) == 0)  { 
    header("Location: dashboard.php"); 
    exit(); 
 } 
 
$notice = mysqli_fetch_assoc($result); 
 
// Handle update 
if ($_SERVER["REQUEST_METHOD"] == "POST")  { 
    $title = sanitize_input($_POST['title']); 
    $content = sanitize_input($_POST['content']); 
    $category = sanitize_input($_POST['category']); 
     
    if (empty($title) || empty($content) || empty($category))  { 
        $error = "All fields are required!"; 
     } else  { 
        $update_query = "UPDATE notices SET title = '$title', content = '$content', category = '$category' WHERE id = $notice_id AND user_id = $user_id"; 
         
        if (mysqli_query($conn, $update_query))  { 
            $success = "Notice updated successfully!"; 
            header("refresh:2;url=dashboard.php"); 
         } else  { 
            $error = "Failed to update notice."; 
         } 
     } 
 } 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Edit Notice - College Notice Board</title> 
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
 
    <!-- Edit Notice Form --> 
    <section class="form-section"> 
        <div class="form-container"> 
            <h2>Edit Notice</h2> 
             
            <?php if ($error): ?> 
                <div class="alert alert-error"><?php echo $error; ?></div> 
            <?php endif; ?> 
             
            <?php if ($success): ?> 
                <div class="alert alert-success"><?php echo $success; ?></div> 
            <?php endif; ?> 
             
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . '?id=' . $notice_id; ?>"> 
                <div class="form-group"> 
                    <label for="title">Title</label> 
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($notice['title']); ?>" required> 
                </div> 
                 
                <div class="form-group"> 
                    <label for="category">Category</label> 
                    <select id="category" name="category" required> 
                        <option value="Academic" <?php if($notice['category'] == 'Academic') echo 'selected'; ?>>Academic</option> 
                        <option value="Events" <?php if($notice['category'] == 'Events') echo 'selected'; ?>>Events</option> 
                        <option value="Exam" <?php if($notice['category'] == 'Exam') echo 'selected'; ?>>Exam</option> 
                        <option value="Sports" <?php if($notice['category'] == 'Sports') echo 'selected'; ?>>Sports</option> 
                        <option value="General" <?php if($notice['category'] == 'General') echo 'selected'; ?>>General</option> 
                    </select> 
                </div> 
                 
                <div class="form-group"> 
                    <label for="content">Content</label> 
                    <textarea id="content" name="content" rows="8" required><?php echo htmlspecialchars($notice['content']); ?></textarea> 
                </div> 
                 
                <button type="submit" class="btn btn-primary btn-block">Update Notice</button> 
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
