<?php 
// Database configuration 
define('DB_HOST', 'localhost'); 
define('DB_USER', 'root'); 
define('DB_PASS', ''); // Leave empty for XAMPP/MAMP default 
define('DB_NAME', 'college_project'); 
 
// Create database connection 
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME); 
 
// Check connection 
if (!$conn)  { 
    die("Connection failed: " . mysqli_connect_error()); 
 } 
 
// Start session for user authentication 
session_start(); 
 
// Function to sanitize input data (SQL injection prevention) 
function sanitize_input($data)  { 
    global $conn; 
    $data = trim($data); 
    $data = stripslashes($data); 
    $data = htmlspecialchars($data); 
    $data = mysqli_real_escape_string($conn, $data); 
    return $data; 
 } 
 
// Function to check if user is logged in 
function is_logged_in()  { 
    return isset($_SESSION['user_id']); 
 } 
 
// Function to redirect to login if not authenticated 
function require_login()  { 
    if (!is_logged_in())  { 
        header("Location: login.php"); 
        exit(); 
     } 
 } 
?>
