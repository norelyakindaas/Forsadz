<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$other_id = intval($_GET['user_id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $other_id);
$stmt->execute();
$other_user = $stmt->get_result()->fetch_assoc();

if(!$other_user){
    die("Utilisateur introuvable");
}

/* تحديث last_seenn */
$conn->query("UPDATE users SET last_seenn=NOW() WHERE id=$user_id");

/* إرسال رسالة */
if(isset($_POST['send'])){
    $msg = base64_encode($_POST['message']); // تشفير Base64
    $image = null;
    $voice = null;

    if(!empty($_FILES['image']['name'])){
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
    }

    if(!empty($_FILES['voice']['name'])){
        $voice = time() . "_" . $_FILES['voice']['name'];
        move_uploaded_file($_FILES['voice']['tmp_name'], "uploads/".$voice);
    }

    $stmt = $conn->prepare("INSERT INTO messages(sender_id, receiver_id, message, image, voice) VALUES(?,?,?,?,?)");
    $stmt->bind_param("iisss", $user_id, $other_id, $msg, $image, $voice);
    $stmt->execute();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Chat avec <?= htmlspecialchars($other_user['first_name']." ".$other_user['last_name']) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twemoji/14.0.2/twemoji.min.css">
<style>
body{margin:0;font-family:Segoe UI;background:#f4f7f6;}
.header{background:#83b89f;color:white;padding:15px;text-align:center;}
.chat-box{height:60vh;overflow:auto;padding:10px;background:#fff;margin:10px;border-radius:15px;}
.msg{margin:5px;padding:10px;border-radius:10px;max-width:70%;word-wrap:break-word;}
.sent{background:#83b89f;color:white;margin-left:auto;}
.received{background:#ddd;}
.send-box{display:flex;padding:10px;background:white;margin:10px;border-radius:10px;align-items:center;gap:5px;}
.send-box input[type="text"]{flex:1;padding:10px;border-radius:8px;border:1px solid #ccc;}
.send-box input[type="file"]{}
.send-box button{padding:10px;background:#83b89f;color:white;border:none;border-radius:8px;cursor:pointer;}
</style>
</head>
<body>

<div class="header">
<?= htmlspecialchars($other_user['first_name']." ".$other_user['last_name']) ?>
</div>

<div id="chatBox" class="chat-box"></div>

<form method="POST" enctype="multipart/form-data" class="send-box">
<input type="text" name="message" placeholder="Écrire un message..." required>
<input type="file" name="image" accept="image/*">
<input type="file" name="voice" accept="audio/*">
<button name="send">Envoyer</button>
</form>

<audio id="notifSound"><source src="notif.mp3"></audio>

<script>
function loadMessages(){
    fetch("load_messages.php?user_id=<?= $other_id ?>")
    .then(res=>res.text())
    .then(data=>{
        let box = document.getElementById("chatBox");
        let prevHeight = box.scrollHeight;
        box.innerHTML = data;
        if(box.scrollHeight > prevHeight) box.scrollTop = box.scrollHeight;
    });
}

setInterval(loadMessages, 1000);
loadMessages();
</script>

</body>
</html>