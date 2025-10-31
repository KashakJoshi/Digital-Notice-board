<?php  
include 'config.php'; 
require_login(); 
 
$notice_id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$user_id = $_SESSION['user_id']; 
 
// Delete notice (only if it belongs to the logged-in user) 
$query = "DELETE FROM notices WHERE id = $notice_id AND user_id = $user_id"; 
 
if (mysqli_query($conn, $query))  { 
    header("Location: dashboard.php"); 
 } else  { 
    echo "Error deleting notice."; 
 } 
exit(); 
?> 
