<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* جلب الإشعارات */
$stmt = $conn->prepare("
    SELECT n.*, u.first_name, u.last_name, u.profile_image 
    FROM notifications n
    LEFT JOIN users u ON n.sender_id = u.id
    WHERE n.user_id=?
    ORDER BY n.created_at DESC
");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$result = $stmt->get_result();

/* عدد غير المقروء */
$count = $conn->query("
    SELECT COUNT(*) as total 
    FROM notifications 
    WHERE user_id=$user_id AND is_read=0
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Notifications</title>

<style>
body{margin:0;font-family:Segoe UI;background:#f4f7f6;}

.header{
    background:#83b89f;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

.badge{
    background:red;
    padding:5px 10px;
    border-radius:50%;
}

/* notification card */
.chat{
    background:white;
    margin:10px;
    padding:15px;
    border-radius:15px;
    display:flex;
    gap:15px;
    transition:0.3s;
}

/* unread */
.unread{
    border-left:5px solid #83b89f;
    background:#f0fdf9;
}

.chat img{
    width:50px;
    height:50px;
    border-radius:50%;
}

.name{font-weight:bold;}

.msg{color:green;}

.time{
    font-size:12px;
    color:#888;
    margin-top:5px;
}
</style>

</head>

<body>

<div class="header">
    <h3>🔔 Notifications</h3>
    <div class="badge" id="notifCount"><?= $count['total'] ?></div>
</div>

<?php while($n=$result->fetch_assoc()){ ?>

<a href="chat.php?user_id=<?= $n['sender_id'] ?>" style="text-decoration:none;color:black;">

<div class="chat <?= $n['is_read']==0 ? 'unread' : '' ?>">

<img src="uploads/<?= $n['profile_image'] ?? 'default.png' ?>">

<div>
    <div class="name">
        <?= htmlspecialchars($n['first_name']." ".$n['last_name']) ?>
    </div>

    <div class="msg">
        <?= htmlspecialchars($n['message']) ?>
    </div>

    <div class="time">
        🕒 <?= date("d M H:i", strtotime($n['created_at'])) ?>
    </div>
</div>

</div>

</a>

<?php } ?>

<audio id="notifSound">
<source src="notif.mp3">
</audio>

<script>
let last = <?= $count['total'] ?>;

setInterval(()=>{
 fetch("get_notifications.php")
 .then(r=>r.json())
 .then(d=>{
   document.getElementById("notifCount").innerText=d.total;

   if(d.total > last){
     document.getElementById("notifSound").play();
   }

   last = d.total;
 });
},3000);
</script>

</body>
</html>