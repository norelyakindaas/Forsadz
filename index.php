<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<meta charset="UTF-8">
<title>تطبيق WAMP - مرحبا</title>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #e6f5f2, #ffffff);
    margin: 0;
    padding: 0;
}
.container {
    width: 450px;
    margin: 100px auto;
    padding: 50px 40px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    text-align: center;
    transition: transform 0.3s ease;
}
.container:hover { transform: translateY(-5px); }
h1 { color: #83b89f; font-size: 36px; margin-bottom: 20px; }
h2 { color: #83b89f; font-size: 36px; margin-bottom: 20px; }
p { font-size: 18px; color: #555; margin-bottom: 30px; }
a {
    display: inline-block;
    margin: 10px;
    padding: 12px 30px;
    background: linear-gradient(135deg, #83b89f, #5fa18b);
    color: white;
    text-decoration: none;
    font-size: 18px;
    font-weight: bold;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: all 0.4s ease;
}
a:hover {
    background: linear-gradient(135deg, #5fa18b, #4f8a74);
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.15);
}
@media screen and (max-width: 500px) {
    .container { width: 90%; padding: 40px 20px; }
    h1 { font-size: 28px; }
    p { font-size: 16px; }
    a { font-size: 16px; padding: 10px 25px; }
}
</style>

<div class="container">
    <h1>Bienvenue sur notre application</h1>
    <h2>forsa_dz</h2>
    <p>Créez un compte ou connectez-vous pour continuer</p>
    <a href="register.php">Créer un  compte</a>
    <a href="login.php">se connecter</a>
</div>