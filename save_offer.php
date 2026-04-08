<?php
session_start();
include "db.php";

$user_id=$_SESSION['user_id'];

$stmt=$conn->prepare("INSERT INTO offres(user_id,titre,entreprise,wilaya,description,telephone,status) VALUES(?,?,?,?,?,?,?)");

$status="pending";

$stmt->bind_param("issssss",
$user_id,
$_POST['titre'],
$_POST['entreprise'],
$_POST['wilaya'],
$_POST['description'],
$_POST['telephone'],
$status
);

$stmt->execute();

echo "En attente de validation";
?>