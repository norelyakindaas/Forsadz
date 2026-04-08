<?php
session_start();
include "db.php";

/* التحقق من id */
if(!isset($_GET['id'])){
    die("ID manquant");
}

$id = intval($_GET['id']);

/* جلب العرض مع صاحبو */
$stmt = $conn->prepare("
SELECT offres.*, users.first_name, users.last_name 
FROM offres 
JOIN users ON offres.user_id = users.id 
WHERE offres.id=?
");
$stmt->bind_param("i",$id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

/* إذا ما لقاش العرض */
if(!$row){
    die("Offre introuvable");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Détails Offre</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI';
    background:#f4f7f6;
}
.header{
    background:linear-gradient(135deg,#83b89f,#5fa18b);
    padding:25px;
    color:white;
}
.card{
    margin:20px;
    background:white;
    padding:20px;
    border-radius:20px;
}
.title{ font-size:22px; font-weight:bold; }
.company{ color:#666; margin:5px 0; }
.actions{ display:flex; gap:10px; margin-top:20px; }
.btn{
    flex:1;
    padding:12px;
    text-align:center;
    border-radius:12px;
    color:green;
    text-decoration:none;
    font-weight:bold;
}
.call{ background:#83b89f; }
.msg{ background:#83b89f; }
</style>

</head>

<body>

<div class="header">
    <h2>Détails de l'offre</h2>
</div>

<div class="card">

    <div class="title">
        <?php echo htmlspecialchars($row['title']); ?>
    </div>

    <div class="company">
        <?php echo htmlspecialchars($row['company']); ?> - 
        <?php echo htmlspecialchars($row['wilaya']); ?>
    </div>

    <p><?php echo htmlspecialchars($row['description']); ?></p>

    <p>
        <b>Publié par:</b> 
        <?php echo htmlspecialchars($row['first_name']." ".$row['last_name']); ?>
    </p>

    <div class="actions">

        <!-- Call (إذا عندك phone في users لازم تجيبيه) -->
        
<a href="tel.php?user_id=<?php echo $row['phone']; ?>" class="btn call">
           📞 Appeler
        </a>

        <!-- Chat -->
        <a href="chat.php?user_id=<?php echo $row['user_id']; ?>" class="btn msg">
            💬 Message
        </a>

    </div>

</div>

</body>
</html>