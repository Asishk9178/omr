<?php 
session_start();
 
// Step 1: Clear all session variables
$_SESSION = array();
 
// Step 2: Destroy the session cookie completely
if(isset($_COOKIE[session_name()])){
    setcookie(session_name(), '', time()-42000, '/');
}
 
// Step 3: Destroy the session
session_destroy();
 
// Step 4: Redirect to login
header("Location: index.php");
exit();
?>