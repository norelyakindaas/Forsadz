<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* جلب الإشعارات مع بيانات المرسل */
$stmt = $conn->prepare("
    SELECT n.*, u.first_name, u.last_name, u.profile_image, n.offer_id 
    FROM notifications n
    LEFT JOIN users u ON n.sender_id = u.id
    WHERE n.user_id = ?
    ORDER BY n.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

/* عدد الإشعارات غير المقروءة */
$count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM notifications WHERE user_id=? AND is_read=0");
$count_stmt->bind_param("i", $user_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result()->fetch_assoc();

/* تعليم كمقروءة */
$update_stmt = $conn->prepare("UPDATE notifications SET is_read=1 WHERE user_id=?");
$update_stmt->bind_param("i", $user_id);
$update_stmt->execute();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Notifications</title>
<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f4f7f6;
}
/* HEADER */
.header{
    background:linear-gradient(135deg,#83b89f,#5fa18b);
    padding:15px;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.badge{
    background:red;
    color:white;
    padding:5px 10px;
    border-radius:50%;
}
/* NOTIF CARD */
.notif{
    background:white;
    margin:10px;
    padding:15px;
    border-radius:15px;
    box-shadow:0 5px 10px rgba(0,0,0,0.1);
    transition:0.3s;
}
.notif:hover{
    transform:scale(1.02);
}
.notif a{
    text-decoration:none;
    color:#333;
}
/* EMPTY */
.empty{
    text-align:center;
    margin-top:50px;
    color:#777;
}
</style>
</head>
<body>
<!-- HEADER -->
<div class="header">
    <h2>🔔 Notifications</h2>
    <div class="badge" id="notifCount"><?= $count_result['total']; ?></div>
</div>

<!-- LIST -->
<div id="notifList">
<?php if($result->num_rows == 0){ ?>
    <div class="empty">Aucune notification</div>
<?php } ?>
<?php while($n = $result->fetch_assoc()){ ?>
    <div class="notif">
        <?php if($n['offer_id']){ ?>
            <a href="pay.php?offer_id=<?= $n['offer_id']; ?>">
                <?= htmlspecialchars($n['message']); ?>
            </a>
        <?php } else { ?>
            <?= htmlspecialchars($n['message']); ?>
        <?php } ?>
    </div>
<?php } ?>
</div>

<!-- SOUND -->
<audio id="notifSound">
    <source src="notif.mp3" type="audio/mpeg">
</audio>

<script>
let lastCount = <?= $count_result['total']; ?>;

// تحديث العدد real-time
function loadNotif(){
    fetch("get_notifications.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("notifCount").innerText = data.total;
        // صوت عند إشعار جديد
        if(data.total > lastCount){
            document.getElementById("notifSound").play();
        }
        lastCount = data.total;
    });
}

// تحديث كل 3 ثواني
setInterval(loadNotif, 3000);
</script>
</body>
</html>