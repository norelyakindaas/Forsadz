<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// حالات الدفع
$show_payment = false;
$paid = false;
$error = "";
$success = "";

// عند الضغط على "Suivant" بعد تعبئة الفورميلار
if(isset($_POST['next_payment'])){
    // حفظ البيانات مؤقتًا في SESSION
    $_SESSION['formation_data'] = [
        'title' => $_POST['title'],
        'specialty' => $_POST['specialty'],
        'price' => $_POST['price'],
        'duration' => $_POST['duration']
    ];
    $show_payment = true;
}

// عند الضغط على "Payer 20 000 DA via BaridiMob"
if(isset($_POST['confirm_payment'])){
    if(isset($_SESSION['formation_data'])){
        $data = $_SESSION['formation_data'];

        // إدخال البيانات في قاعدة البيانات بحالة pending
        $stmt = $conn->prepare("INSERT INTO formations(user_id,title,specialty,price,duration,status) VALUES(?,?,?,?,?,'pending')");
        $stmt->bind_param("issss",$user_id,$data['title'],$data['specialty'],$data['price'],$data['duration']);
        $stmt->execute();

        unset($_SESSION['formation_data']);
        $success = "تمت إضافة الدورة! ستظهر بعد موافقة Admin.";
    } else {
        $error = "حدث خطأ، يرجى إعادة المحاولة.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nouvelle Formation</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#e6f5f2;color:#222;padding:50px;}
.form-container{max-width:600px;margin:auto;background:white;padding:20px;border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.form-container h2{color:#83b89f;margin-bottom:20px;}
.form-container input, .form-container button{width:100%;padding:10px;margin-bottom:15px;border-radius:5px;border:1px solid #ccc;}
.form-container button{background:linear-gradient(135deg,#83b89f,#5fa18b);color:white;font-weight:bold;border:none;cursor:pointer;transition:0.3s;}
.form-container button:hover{transform:scale(1.05);}
.payment-box{background:#f0fdf9;padding:15px;border-radius:10px;text-align:center;margin-bottom:15px;box-shadow:0 3px 10px rgba(0,0,0,0.1);}
.error-msg{color:red;margin-bottom:10px;}
.success-msg{color:green;margin-bottom:10px;}
</style>
</head>
<body>
<div class="form-container">
<h2>Ajouter une Formation (20 000 DA via BaridiMob)</h2>

<?php if($error) echo "<p class='error-msg'>$error</p>"; ?>
<?php if($success) echo "<p class='success-msg'>$success</p>"; ?>

<?php if(!$show_payment && !$success): ?>
<!-- FORMULAIRE -->
<form method="POST">
    <input type="text" name="title" placeholder="Nom de la formation" required>
    <input type="text" name="specialty" placeholder="Spécialité (ex: Java, Marketing)" required>
    <input type="text" name="price" placeholder="Prix (DA) ou Gratuit" required>
    <input type="text" name="duration" placeholder="Durée (ex: 1 mois)" required>
    <button type="submit" name="next_payment">Suivant</button>
</form>
<?php endif; ?>

<?php if($show_payment): ?>
<div class="payment-box">
    <h3>Procéder au paiement via BaridiMob</h3>
    <p>Montant à payer: <strong>20 000 DA</strong></p>
    <p>Numéro de paiement : <strong>1234-5678-9012</strong></p>
    <p>Ou utilisez le QR Code suivant :</p>
    <img src="baridimob_qr.png" alt="BaridiMob QR" style="width:150px;">
    <form method="POST" style="margin-top:15px;">
        <button type="submit" name="confirm_payment">Confirmer le paiement</button>
    </form>
</div>
<?php endif; ?>

</div>
</body>
</html>