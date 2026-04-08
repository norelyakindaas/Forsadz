<?php

use PHPMailer\PHPMailer\PHPMailer;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

function sendEmail($email, $name){

    $mail = new PHPMailer(true);

    // إعدادات SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    // ⚠️ حطي ايميلك هنا
    $mail->Username = 'marouadaas5@gmail.com';

    // ⚠️ هنا App Password (مش كلمة السر)
    $mail->Password = '/* The string `cwtz ndxw qirj tarl` in the code snippet is not the actual password for the email account. It is a placeholder indicating that you should replace it with the actual App Password for your Gmail account. */
    tflquhhrawmyccir';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // المرسل
    $mail->setFrom('youremail@gmail.com', 'Forsa DZ');

    // المستقبل
    $mail->addAddress($email, $name);

    // محتوى الرسالة
    $mail->isHTML(true);
    $mail->Subject = 'Bienvenue 🎉';
    $mail->Body = "
        <h2>Bonjour $name 👋</h2>
        <p>Votre compte a été créé avec succès ✅</p>
        <p>Bienvenue dans Forsa DZ 🚀</p>
    ";

    $mail->send();
}
?>