<?php
session_start();
include "db.php";

// التحقق من تسجيل الدخول
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}


$user_id = $_SESSION['user_id'];

// جلب بيانات المستخدم
$stmt2 = $conn->prepare("SELECT first_name,last_name,profile_image FROM users WHERE id=?");
$stmt2->bind_param("i",$user_id);
$stmt2->execute();
$user_data = $stmt2->get_result()->fetch_assoc();
$fullname = $user_data['first_name']." ".$user_data['last_name'];
$profile_img = $user_data['profile_image'] ?? 'default.png';



// البحث عن المستخدمين
$search_results = [];
if(isset($_GET['search_user']) && !empty($_GET['search_user'])){
    $search = "%".$_GET['search_user']."%";
    $stmt_search = $conn->prepare("
        SELECT id, first_name, last_name, profile_image
        FROM users
        WHERE (first_name LIKE ? OR last_name LIKE ?) AND id != ?
    ");
    $stmt_search->bind_param("ssi",$search,$search,$user_id);
    $stmt_search->execute();
    $search_results = $stmt_search->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Chat
$chat_msgs = [];
$chat_user = null;
$chat_user_data = null;
if(isset($_GET['chat_with'])){
    $chat_user = $_GET['chat_with'];

    // إرسال رسالة جديدة
    if(isset($_POST['send_msg'])){
        $msg = $_POST['message'];
        $stmt_insert = $conn->prepare("INSERT INTO messages(sender_id, receiver_id, message) VALUES(?,?,?)");
        $stmt_insert->bind_param("iis",$user_id,$chat_user,$msg);
        $stmt_insert->execute();
        header("Location: app.php?chat_with=".$chat_user);
        exit();
    }

    // تحويل الرسائل كمقروءة
    $stmt_read = $conn->prepare("UPDATE messages SET is_read=1 WHERE sender_id=? AND receiver_id=?");
    $stmt_read->bind_param("ii",$chat_user,$user_id);
    $stmt_read->execute();

    // جلب بيانات الشخص الآخر
    $stmt_user = $conn->prepare("SELECT first_name,last_name,profile_image FROM users WHERE id=?");
    $stmt_user->bind_param("i",$chat_user);
    $stmt_user->execute();
    $chat_user_data = $stmt_user->get_result()->fetch_assoc();
    $chat_user_name = $chat_user_data['first_name']." ".$chat_user_data['last_name'];
    $chat_user_img = $chat_user_data['profile_image'] ?? 'default.png';

    // جلب الرسائل
    $stmt_chat = $conn->prepare("
        SELECT messages.*, users.profile_image, CONCAT(users.first_name,' ',users.last_name) AS sender_name
        FROM messages
        JOIN users ON messages.sender_id = users.id
        WHERE (sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)
        ORDER BY messages.created_at ASC
    ");
    $stmt_chat->bind_param("iiii",$user_id,$chat_user,$chat_user,$user_id);
    $stmt_chat->execute();
    $chat_msgs = $stmt_chat->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Forsa DZ</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif;}
body{transition:0.3s;}
body.light{background:linear-gradient(135deg,#e6f5f2,#ffffff);color:#222;}
body.dark{background:#1e1e1e;color:#fff;}

/* ===== NAVBAR ===== */
.navbar{position:fixed;width:100%;top:0;left:0;padding:15px 50px;display:flex;justify-content:space-between;align-items:center;background: rgba(255,255,255,0.6);backdrop-filter: blur(15px);box-shadow:0 5px 20px rgba(0,0,0,0.05);z-index:1000;}
.navbar .logo{display:flex;align-items:center;font-size:22px;font-weight:bold;color:#83b89f;}
.navbar .logo img{width:40px;margin-right:10px;}
.nav-links a{margin-left:25px;color:#333;font-weight:600;position:relative;transition:0.3s;}
.nav-links a span{color:red;font-weight:bold;margin-left:5px;}
.nav-links a::after{content:'';position:absolute;left:0;bottom:-5px;width:0;height:3px;background:#83b89f;transition:0.3s;}
.nav-links a:hover::after{width:100%;}
.nav-links a:hover{color:#83b89f;}

/* ===== HERO ===== */
.hero{height:100vh;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;padding-top:80px;animation:fadeIn 1.5s ease-in-out;}
.hero h1{font-size:55px;color:#83b89f;margin-bottom:20px;}
.hero p{font-size:20px;color:#666;max-width:600px;margin-bottom:50px;}
.hero .buttons{display:flex;gap:40px;flex-wrap:wrap;justify-content:center;}
.btn{padding:22px 50px;font-size:20px;font-weight:bold;border-radius:15px;color:white;background:linear-gradient(135deg,#83b89f,#5fa18b);position:relative;overflow:hidden;transition:0.4s;}
.btn::before{content:'';position:absolute;top:0;left:-100%;width:100%;height:100%;background:rgba(255,255,255,0.3);transform:skewX(-25deg);transition:0.7s;}
.btn:hover::before{left:200%;}
.btn:hover{transform:translateY(-10px) scale(1.08);box-shadow:0 20px 40px rgba(0,0,0,0.2);}

/* ===== SEARCH & CHAT ===== */
.search-results, .chat-box{max-width:700px;margin:20px auto;padding:15px;border-radius:10px;background:#f0fdf9;}
.search-results p{padding:10px;background:white;margin:5px 0;border-radius:8px;display:flex;align-items:center;justify-content:space-between;}
.chat-box{height:400px;overflow-y:auto;border:1px solid #ccc;background:white;}
.chat-msg{display:flex;margin:5px 0;align-items:flex-end;animation:fadeInMsg 0.5s;}
.chat-msg img{width:40px;height:40px;border-radius:50%;margin-right:10px;}
.chat-msg.outgoing{justify-content:flex-end;}
.chat-msg.outgoing p{background:#83b89f;color:white;padding:10px 15px;border-radius:15px;}
.chat-msg.incoming p{background:#ddd;color:#333;padding:10px 15px;border-radius:15px;}
@keyframes fadeIn{from{opacity:0;transform:translateY(40px);}to{opacity:1;transform:translateY(0);}}
@keyframes fadeInMsg{from{opacity:0;transform:translateX(-20px);}to{opacity:1;transform:translateX(0);}}
</style>
</head>
<body class="<?php echo $theme;?>">

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo"><img src="1.jpg" alt="logo">forsa_dz</div>
    <div class="nav-links">
        <a href="app.php">Accueil</a>
        <a href="setting.php">Setting</a>
        <a href="notifications.php">notifications</a>
        <a href="profile.php">Profil (<?php echo $fullname;?>)</a>
    </div>
</div>

<!-- SEARCH -->
<form method="GET" style="max-width:700px;margin:100px auto 0;display:flex;gap:10px;">
<input type="text" name="search_user" placeholder="Chercher utilisateur..." style="flex:1;padding:10px;border-radius:5px;border:1px solid #ccc;">
<button type="submit" style="padding:10px 15px;background:#83b89f;color:white;border:none;border-radius:5px;">Rechercher</button>
</form>

<!-- SEARCH RESULTS -->
<?php if(!empty($search_results)): ?>
<div class="search-results">
<h3 style="color:#83b89f;">Résultats de recherche</h3>
<?php foreach($search_results as $user): ?>
<p>
    <span><?php echo htmlspecialchars($user['first_name']." ".$user['last_name']); ?></span>
    <a href="app.php?chat_with=<?php echo $user['id'];?>" style="background:#83b89f;color:white;padding:5px 10px;border-radius:5px;">Message</a>
</p>
<?php endforeach;?>
</div>
<?php endif;?>

<!-- HERO -->
<div class="hero">
<h1>Nos Offres</h1>
<p>Découvrez les meilleures opportunités d'emploi et formations pour booster votre carrière professionnelle.</p>
<div class="buttons">
    <a href="offres.php" class="btn">Offres d'emploi</a>
    <a href="formations.php" class="btn">Nos Formations</a>
</div>
</div>

<!-- CHAT -->
<?php if($chat_user): ?>
<div class="chat-box">
    <?php foreach($chat_msgs as $msg):
    $is_out = ($msg['sender_id']==$user_id);
    $img = $is_out ? $profile_img : ($msg['profile_image'] ?? 'default.png');
?>
<div class="chat-msg <?php echo $is_out?'outgoing':'incoming';?>">
    <?php if(!$is_out): ?><img src="uploads/<?php echo $img;?>" alt="user"><?php endif; ?>
    <p><?php echo htmlspecialchars($msg['message']);?></p>
    <?php if($is_out): ?><img src="uploads/<?php echo $img;?>" alt="user"><?php endif; ?>
</div>
<?php endforeach;?>
</div>

<form method="POST" style="max-width:700px;margin:10px auto;display:flex;gap:5px;">
<input type="text" name="message" placeholder="Écrire message..." required style="flex:1;padding:10px;border-radius:5px;border:1px solid #ccc;">
<button name="send_msg" style="padding:10px 15px;background:#83b89f;color:white;border:none;border-radius:5px;">Envoyer</button>
</form>
<?php endif;?>

<!-- Badge تحديث ديناميكي -->
<script>
setInterval(()=>{
fetch('notif_count.php').then(res=>res.text()).then(count=>{
document.getElementById('notif-count').innerText=count;
});
},5000);
</script>

</body>
</html>