<?php
session_start();
include "db.php";

/* جلب غير العروض المقبولة والمدفوعة */
$result = $conn->query("SELECT * FROM offres WHERE status='approved' AND payment_status='paid' ORDER BY created_at DESC");

$total = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nos Offres</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f7f6;
}

.header{
    background:linear-gradient(135deg,#83b89f,#5fa18b);
    padding:30px 20px;
    text-align:center;
    color:white;
    border-bottom-left-radius:30px;
    border-bottom-right-radius:30px;
    animation:slideDown 1s ease;
}

.header h1{ margin:0; font-size:28px; }

.count{
    margin-top:5px;
    font-size:14px;
    opacity:0.9;
}

/* SEARCH */
.search-box{
    margin:20px;
    background:white;
    padding:12px 15px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    display:flex;
    align-items:center;
    gap:10px;
}

.search-box input{
    border:none;
    outline:none;
    width:100%;
    font-size:16px;
}

/* OFFERS */
.offers{ padding:15px; }

.card{
    background:white;
    padding:15px;
    border-radius:20px;
    margin-bottom:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    animation:fadeUp 0.6s ease;
    transition:0.3s;
    position:relative;
}

.card:hover{ transform:translateY(-5px); }

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:15px;
    margin-bottom:10px;
}

.title{
    font-size:18px;
    font-weight:bold;
    color:#333;
}

.company{
    color:#777;
    margin:5px 0;
}

.badge{
    display:inline-block;
    padding:5px 10px;
    border-radius:10px;
    font-size:12px;
    background:#d4edda;
    color:#155724;
    margin-top:5px;
}

/* NEW BADGE */
.new{
    position:absolute;
    top:10px;
    left:10px;
    background:red;
    color:white;
    padding:5px 8px;
    font-size:11px;
    border-radius:8px;
}

/* DATE */
.date{
    font-size:12px;
    color:#999;
    margin-top:5px;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 20px;
    background:#83b89f;
    color:white;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
}

.btn:hover{ background:#5fa18b; }

/* FAVORITE */
.fav{
    position:absolute;
    top:10px;
    right:10px;
    font-size:18px;
    cursor:pointer;
}

/* ADD BUTTON */
.add-btn{
    position:fixed;
    bottom:25px;
    right:25px;
    background:#83b89f;
    color:white;
    width:60px;
    height:60px;
    border-radius:50%;
    font-size:30px;
    display:flex;
    justify-content:center;
    align-items:center;
    text-decoration:none;
    box-shadow:0 10px 20px rgba(0,0,0,0.2);
    transition:0.3s;
}

.add-btn:hover{ transform:scale(1.1); }

.empty{
    text-align:center;
    color:#777;
    margin-top:50px;
}

@keyframes slideDown{
    from{transform:translateY(-100px); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}

@keyframes fadeUp{
    from{transform:translateY(40px); opacity:0;}
    to{transform:translateY(0); opacity:1;}
}
</style>

</head>

<body>

<!-- HEADER -->
<div class="header">
    <h1>Nos Offres</h1>
    <div class="count"><?php echo $total; ?> offres disponibles</div>
</div>

<!-- SEARCH -->
<div class="search-box">
    🔍
    <input type="text" placeholder="Rechercher..." id="search">
</div>

<!-- OFFERS -->
<div class="offers" id="offersList">

<?php if($total == 0){ ?>
<div class="empty">Aucune offre disponible pour le moment</div>
<?php } ?>

<?php while($row = $result->fetch_assoc()){ ?>

<?php
// عرض جديد إذا أقل من يوم
$isNew = (strtotime($row['created_at']) > strtotime("-1 day"));
?>

<div class="card">

<?php if($isNew){ ?>
<div class="new">NEW</div>
<?php } ?>

<div class="fav">❤️</div>

<img src="uploads/<?php echo $row['image']; ?>">

<div class="title"><?php echo $row['title']; ?></div>

<div class="company">
<?php echo $row['company']; ?> - <?php echo $row['wilaya']; ?>
</div>

<div class="badge">Offre validée ✔️</div>
<div class="date">
📅 <?php echo date("d M Y", strtotime($row['created_at'])); ?>
</div>

<a href="offre_details.php?id=<?php echo $row['id']; ?>" class="btn">
Consulter
</a>

</div>

<?php } ?>

</div>

<!-- ADD BUTTON -->
<a href="add_offer.php" class="add-btn">+</a>

<!-- SEARCH SCRIPT -->
<script>
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(value) ? "block" : "none";
    });
});
</script>

</body>
</html>