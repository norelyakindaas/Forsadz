<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'] ?? 0;

// جلب كل الدورات التي تمت الموافقة عليها
$stmt = $conn->prepare("SELECT formations.*, users.first_name, users.last_name 
                        FROM formations 
                        JOIN users ON formations.user_id = users.id 
                        WHERE status='approved'
                        ORDER BY formations.created_at DESC");
$stmt->execute();
$formations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nos Formations</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#e6f5f2;color:#222;padding:50px;}
.container{max-width:900px;margin:auto;}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.header h1{color:#83b89f;}
.header button{padding:10px 15px;background:linear-gradient(135deg,#83b89f,#5fa18b);color:white;border:none;border-radius:5px;cursor:pointer;transition:0.3s;}
.header button:hover{transform:scale(1.05);}
.card{background:white;padding:15px;margin-bottom:15px;border-radius:10px;box-shadow:0 3px 10px rgba(0,0,0,0.1);transition:0.3s;}
.card:hover{transform:scale(1.02);}
.card h3{color:#83b89f;margin-bottom:10px;}
.card p{margin:5px 0;}
.card .buttons{margin-top:10px;}
.card button{margin-right:10px;padding:8px 12px;border:none;border-radius:5px;background:linear-gradient(135deg,#83b89f,#5fa18b);color:white;cursor:pointer;transition:0.3s;}
.card button:hover{transform:scale(1.05);}
</style>
</head>
<body>
<div class="container">
<div class="header">
    <h1>Nos Formations</h1>
    <button onclick="window.location.href='nouveau_formation.php'">Ajouter une Formation</button>
</div>

<?php foreach($formations as $f): ?>
<div class="card">
    <h3><?php echo htmlspecialchars($f['title']); ?></h3>
    <p><strong>Spécialité:</strong> <?php echo htmlspecialchars($f['specialty']); ?></p>
    <p><strong>Prix:</strong> <?php echo htmlspecialchars($f['price']); ?></p>
    <p><strong>Durée:</strong> <?php echo htmlspecialchars($f['duration']); ?></p>
    <p><strong>Publié par:</strong> <?php echo htmlspecialchars($f['first_name'].' '.$f['last_name']); ?></p>
    <div class="buttons">
        <button onclick="alert('Plus d\'infos ici!')">Voir Détails</button>
        <button onclick="window.location.href='https://t.me/YourTelegramUsername'">Contacter (Telegram)</button>
    </div>
</div>
<?php endforeach; ?>

</div>
</body>
</html>