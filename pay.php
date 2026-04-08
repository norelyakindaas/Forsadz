<?php
session_start();
include "db.php";

if(!isset($_GET['offer_id'])){
    die("No offer selected");
}

$offer_id = intval($_GET['offer_id']);

/* جلب العرض */
$offer = $conn->query("SELECT * FROM offres WHERE id=$offer_id")->fetch_assoc();

/* عند الضغط على confirm */
if(isset($_POST['pay'])){
    
    // هنا نعتبر الدفع تم (simulation)
    $conn->query("UPDATE offres SET payment_status='paid' WHERE id=$offer_id");

    header("Location: success.php");
}
?>

<h2>Paiement Offre</h2>

<p>Montant: <b>20000 DZD</b></p>

<form method="POST">
    <button name="pay">Confirmer Paiement</button>
</form>