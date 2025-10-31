<?php  
include 'config.php'; 
 
// Redirect if already logged in 
if (is_logged_in())  { 
    header("Location: dashboard.php"); 
    exit(); 
 } 
 
$error = ''; 
 
// Handle login form submission 
if ($_SERVER["REQUEST_METHOD"] == "POST")  { 
    $username = sanitize_input($_POST['username']); 
    $password = $_POST['password']; 
     
    // Validation 
    if (empty($username) || empty($password))  { 
        $error = "All fields are required!"; 
     } else  { 
        // Check if user exists 
        $query = "SELECT * FROM users WHERE username = '$username'"; 
        $result = mysqli_query($conn, $query); 
         
        if (mysqli_num_rows($result) == 1)  { 
            $user = mysqli_fetch_assoc($result); 
             
            // Verify password 
            if (password_verify($password, $user['password']))  { 
                // Set session variables 
                $_SESSION['user_id'] = $user['id']; 
                $_SESSION['username'] = $user['username']; 
                $_SESSION['email'] = $user['email']; 
                 
                // Redirect to dashboard 
                header("Location: dashboard.php"); 
                exit(); 
             } else  { 
                $error = "Invalid username or password!"; 
             } 
         } else  { 
            $error = "Invalid username or password!"; 
         } 
     } 
 } 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login - College Notice Board</title> 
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
                <li><a href="login.php" class="active">Login</a></li> 
                <li><a href="register.php">Register</a></li> 
            </ul> 
        </div> 
    </nav> 
 
    <!-- Login Form --> 
    <section class="form-section"> 
        <div class="form-container"> 
            <h2>Login</h2> 
             
            <?php if ($error): ?> 
                <div class="alert alert-error"><?php echo $error; ?></div> 
            <?php endif; ?> 
             
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"> 
                <div class="form-group"> 
                    <label for="username">Username</label> 
                    <input type="text" id="username" name="username" required> 
                </div> 
                 
                <div class="form-group"> 
                    <label for="password">Password</label> 
                    <input type="password" id="password" name="password" required> 
                </div> 
                 
                <button type="submit" class="btn btn-primary btn-block">Login</button> 
            </form> 
             
            <p class="form-footer">Don't have an account? <a href="register.php">Register here</a></p> 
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
