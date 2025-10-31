<?php  
include 'config.php'; 
 
// Redirect if already logged in 
if (is_logged_in())  { 
    header("Location: dashboard.php"); 
    exit(); 
 } 
 
$error = ''; 
$success = ''; 
 
// Handle registration form submission 
if ($_SERVER["REQUEST_METHOD"] == "POST")  { 
    $username = sanitize_input($_POST['username']); 
    $email = sanitize_input($_POST['email']); 
    $password = $_POST['password']; 
    $confirm_password = $_POST['confirm_password']; 
     
    // Validation 
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password))  { 
        $error = "All fields are required!"; 
     } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))  { 
        $error = "Invalid email format!"; 
     } elseif (strlen($password) < 6)  { 
        $error = "Password must be at least 6 characters!"; 
     } elseif ($password !== $confirm_password)  { 
        $error = "Passwords do not match!"; 
     } else  { 
        // Check if username or email already exists 
        $check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'"; 
        $check_result = mysqli_query($conn, $check_query); 
         
        if (mysqli_num_rows($check_result) > 0)  { 
            $error = "Username or email already exists!"; 
         } else  { 
            // Hash password for security 
            $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
             
            // Insert new user 
            $insert_query = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')"; 
             
            if (mysqli_query($conn, $insert_query))  { 
                $success = "Registration successful! You can now login."; 
             } else  { 
                $error = "Registration failed. Please try again."; 
             } 
         } 
     } 
 } 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Register - College Notice Board</title> 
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
                <li><a href="login.php">Login</a></li> 
                <li><a href="register.php" class="active">Register</a></li> 
            </ul> 
        </div> 
    </nav> 
 
    <!-- Registration Form --> 
    <section class="form-section"> 
        <div class="form-container"> 
            <h2>Create Account</h2> 
             
            <?php if ($error): ?> 
                <div class="alert alert-error"><?php echo $error; ?></div> 
            <?php endif; ?> 
             
            <?php if ($success): ?> 
                <div class="alert alert-success"><?php echo $success; ?></div> 
            <?php endif; ?> 
             
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"> 
                <div class="form-group"> 
                    <label for="username">Username</label> 
                    <input type="text" id="username" name="username" required> 
                </div> 
                 
                <div class="form-group"> 
                    <label for="email">Email</label> 
                    <input type="email" id="email" name="email" required> 
                </div> 
                 
                <div class="form-group"> 
                    <label for="password">Password</label> 
                    <input type="password" id="password" name="password" required> 
                </div> 
                 
                <div class="form-group"> 
                    <label for="confirm_password">Confirm Password</label> 
                    <input type="password" id="confirm_password" name="confirm_password" required> 
                </div> 
                 
                <button type="submit" class="btn btn-primary btn-block">Register</button> 
            </form> 
             
            <p class="form-footer">Already have an account? <a href="login.php">Login here</a></p> 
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
