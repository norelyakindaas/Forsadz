<?php
session_start();
include 'db.php'; // الاتصال بقاعدة البيانات

// إضافة PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name  = htmlspecialchars($_POST['last_name']);
    $email      = htmlspecialchars($_POST['email']);
    $password   = password_hash($_POST['password'], PASSWORD_DEFAULT); // تشفير كلمة المرور

    // التحقق إذا الإيميل مستخدم
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s",$email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "هذا البريد مستخدم من قبل";
    } else {
        // حفظ المستخدم في قاعدة البيانات
        $stmt = $conn->prepare("INSERT INTO users (first_name,last_name,email,password) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss",$first_name,$last_name,$email,$password);
        $stmt->execute();
        $_SESSION['user_id'] = $stmt->insert_id;

        // ===== إرسال الإيميل الترحيبي =====
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'marouadaas5@gmail.com';   // Gmail تاعك
            $mail->Password   = ' tflquhhrawmyccir';       // App Password جديد
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;
            $mail->SMTPDebug  = 0; // 2 إذا تريد تفاصيل أثناء التجريب

            $mail->setFrom('youremail@gmail.com', 'Forsa_DZ');
            $mail->addAddress($email, "$first_name $last_name");

            $mail->isHTML(true);
            $mail->Subject = "Bienvenue chez Forsa_DZ !";
            $mail->Body    = "
                <div style='font-family:Arial, sans-serif; color:#333;'>
                    <h2 style='color:#5fa18b;'>Bonjour $first_name $last_name !</h2>
                    <p>Bienvenue chez <b>Forsa_DZ</b> ! Nous sommes ravis de vous compter parmi nous.</p>
                    <p>Vous pouvez dès maintenant <a href='http://localhost/memoir/login.php'>vous connecter</a> à votre compte.</p>
                    <hr>
                    <p style='font-size:12px; color:#999;'>Ceci est un message automatique, ne pas répondre.</p>
                </div>
            ";

            $mail->send();
        } catch (Exception $e) {
            // الخطأ يسجل في لوج لكن التسجيل ينجح
            error_log("Erreur d'envoi email: {$mail->ErrorInfo}");
        }

        // إعادة التوجيه بعد التسجيل
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!-- HTML Form كما هو موجود عندك -->
<style>
/* نفس CSS السابق بدون تغيير */
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #e6f5f2, #ffffff); margin:0; padding:0; }
.container { width:400px; margin:80px auto; padding:40px 30px; background:#fff; border-radius:16px; box-shadow:0 12px 25px rgba(0,0,0,0.12); transition: transform 0.3s ease; }
.container:hover { transform: translateY(-5px); }
h2 { text-align:center; color:#83b89f; margin-bottom:30px; font-size:28px; font-weight:bold; letter-spacing:1px; }
input[type="text"], input[type="email"], input[type="password"] { width:100%; padding:14px 12px; margin:10px 0 20px 0; border:1px solid #ccc; border-radius:12px; font-size:16px; box-sizing:border-box; transition: all 0.3s ease; }
input:focus { border-color:#83b89f; box-shadow:0 0 10px rgba(131,184,159,0.3); outline:none; }
button { width:100%; padding:14px; background: linear-gradient(135deg, #83b89f, #5fa18b); border:none; border-radius:12px; color:white; font-size:18px; font-weight:bold; cursor:pointer; box-shadow:0 6px 15px rgba(0,0,0,0.1); transition: all 0.4s ease; }
button:hover { background: linear-gradient(135deg, #5fa18b, #4f8a74); transform: translateY(-2px); box-shadow:0 8px 18px rgba(0,0,0,0.15); }
a { color:#83b89f; text-decoration:none; font-weight:500; } a:hover { text-decoration:underline; }
.error { color:#e74c3c; margin-bottom:15px; text-align:center; font-weight:bold; }
</style>

<div class="container">
    <h2>تسجيل حساب جديد</h2>
    <?php if(isset($error)) echo '<div class="error">'.$error.'</div>'; ?>
    <form method="POST" action="">
        <input type="text" name="first_name" placeholder="الاسم" required>
        <input type="text" name="last_name" placeholder="اللقب" required>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة السر" required>
        <button type="submit">تسجيل</button>
    </form>
    <p>هل لديك حساب؟ <a href="login.php">دخول</a></p>
</div>