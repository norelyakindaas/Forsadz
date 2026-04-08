<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Mon CV</title>
<style>
body{font-family:Arial;padding:40px;}
.cv{max-width:700px;margin:auto;}
h1{color:#83b89f;}
</style>
</head>
<body>

<div class="cv">
<h1></h1>
<p><strong>Téléphone:</strong> <?php echo $user['phone']; ?></p>
<p><strong>Adresse:</strong> <?php echo $user['address']; ?></p>

<h3>Compétences</h3>
<p><?php echo $user['skills']; ?></p>

<h3>Education</h3>
<p><?php echo $user['education']; ?></p>

<h3>Expérience</h3>
<p><?php echo $user['experience']; ?></p>
</div>

</body>
</html>