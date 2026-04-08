<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare("SELECT first_name,last_name,email FROM users WHERE id=?");
$stmt->bind_param("i",$_SESSION['user_id']);
$stmt->execute();
$stmt->bind_result($first_name,$last_name,$email);
$stmt->fetch();
$stmt->close();
?>

<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #e6f5f2, #ffffff); margin:0; padding:0; }
.dashboard-container { width:600px; margin:80px auto; padding:40px 30px; background:#fff; border-radius:16px; box-shadow:0 12px 25px rgba(0,0,0,0.12); text-align:center; transition: transform 0.3s ease; }
.dashboard-container:hover { transform: translateY(-5px); }
.dashboard-container h2 { color:#83b89f; font-size:28px; }
.dashboard-container p { font-size:18px; color:#333; margin-bottom:25px; }
.dashboard-container button { width:200px; padding:12px; font-size:18px; background: linear-gradient(135deg, #83b89f, #5fa18b); border:none; border-radius:12px; color:white; cursor:pointer; box-shadow:0 6px 15px rgba(0,0,0,0.1); transition: all 0.4s ease; }
.dashboard-container button:hover { background: linear-gradient(135deg, #5fa18b, #4f8a74); transform: translateY(-2px); box-shadow:0 8px 18px rgba(0,0,0,0.15); }
</style>

<div class="dashboard-container">
    <h2>Bienvenue <?php echo $first_name . " " . $last_name; ?>!</h2>
    <p>Email: <?php echo $email; ?></p>
    <form action="app.php" method="post">
        <button type="submit">دخول</button>
    </form>
</div>