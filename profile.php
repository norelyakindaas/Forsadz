<?php
session_start();
include "db.php"; 

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* جلب بيانات المستخدم */
$result = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user = $result->fetch_assoc();

/* تغيير الصورة */
if(isset($_POST['upload_image'])){
    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp,"uploads/".$image);

    $conn->query("UPDATE users SET profile_image='$image' WHERE id=$user_id");
    header("Location: profile.php");
}

/* تغيير كلمة السر */
if(isset($_POST['change_password'])){
    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $conn->query("UPDATE users SET password='$newpass' WHERE id=$user_id");
}

/* حفظ معلومات CV */
if(isset($_POST['save_cv'])){
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $skills = $_POST['skills'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];

    $conn->query("UPDATE users SET 
        phone='$phone',
        address='$address',
        skills='$skills',
        education='$education',
        experience='$experience'
        WHERE id=$user_id");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>
<style>
body{font-family:Arial;background:#f4f9f8;padding:40px;}
.container{max-width:800px;margin:auto;background:white;padding:30px;border-radius:15px;box-shadow:0 10px 25px rgba(0,0,0,0.1);}
img{width:120px;height:120px;border-radius:50%;object-fit:cover;}
h2{color:#83b89f;}
input,textarea{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #ccc;}
button{background:#83b89f;color:white;padding:10px 20px;border:none;border-radius:8px;cursor:pointer;}
button:hover{background:#5fa18b;}
.section{margin-top:30px;}
</style>
</head>
<body>

<div class="container">

<h2>Profil</h2>

<img src="uploads/<?php echo $user['profile_image']; ?>">

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image">
    <button name="upload_image">Changer Image</button>
</form>

<div class="section">
<h3>Changer mot de passe</h3>
<form method="POST">
    <input type="password" name="new_password" placeholder="Nouveau mot de passe" required>
    <button name="change_password">Modifier</button>
</form>
</div>

<div class="section">
<h3>Créer CV</h3>
<form method="POST">
    <input type="text" name="phone" placeholder="Téléphone" value="<?php echo $user['phone']; ?>">
    <input type="text" name="address" placeholder="Adresse" value="<?php echo $user['address']; ?>">
    <textarea name="skills" placeholder="Compétences"><?php echo $user['skills']; ?></textarea>
    <textarea name="education" placeholder="Education"><?php echo $user['education']; ?></textarea>
    <textarea name="experience" placeholder="Expérience"><?php echo $user['experience']; ?></textarea>
    <button name="save_cv">Enregistrer CV</button>
</form>
</div>

<div class="section">
<a href="cv.php"><button>Voir mon CV</button></a>
</div>
<a href="generate_pdf.php">
    <button>Télécharger mon CV en PDF</button>
</a>

</div>
</body>
</html>