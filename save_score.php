<?php
require_once('config.php');
session_start();

// Check if student is logged in
if(!isset($_SESSION['user_id'])){
    echo "Error: Unauthorized";
    exit();
}

if(isset($_POST['score'])){
    $user_id = $_SESSION['user_id']; 
    $score   = (int)$_POST['score'];
    $total   = (int)$_POST['total'];
    $subject = "Web Development"; // You can make this dynamic later

    // SQL to save the results
    $sql = "INSERT INTO quiz_results (user_id, subject, score, total) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $result = $stmt->execute([$user_id, $subject, $score, $total]);

    if($result){
        echo "Success";
    } else {
        echo "Failed to save";
    }
}
?>