<?php
session_start();

// 1. Remove Admin-specific session data
unset($_SESSION['admin']);
unset($_SESSION['admin_username']);

// 2. Completely destroy the session to ensure a clean exit
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// 3. Redirect back to your unified login page
header("Location: index.php");
exit();
?>