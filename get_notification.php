<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

$result = $conn->query("
SELECT COUNT(*) as total 
FROM notifications 
WHERE user_id=$user_id AND is_read=0
");

echo json_encode($result->fetch_assoc());