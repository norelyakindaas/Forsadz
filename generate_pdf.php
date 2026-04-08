<?php
session_start();
include "db.php"; // اتصال قاعدة البيانات
require('fpdf/fpdf.php');
// تحقق إذا المستخدم مسجل
if(!isset($_SESSION['user_id'])){
    die("Session non définie !"); // debug
}



// جلب بيانات المستخدم
$result = $conn->query("SELECT * FROM users WHERE id=$user_id");
if(!$result){
    die("Erreur SQL: ".$conn->error); // debug
}

$user = $result->fetch_assoc();
if(!$user){
    die("Utilisateur non trouvé !"); // debug
}

// تحميل مكتبة FPDF
require('fpdf/fpdf.php');

// إنشاء PDF
$pdf = new FPDF();
$pdf->AddPage();

// اسم المستخدم كبير
$pdf->SetFont('Arial','B',20);
$pdf->SetTextColor(131,184,159);
$pdf->Cell(0,15, $user['name'],0,1);

// معلومات التواصل
$pdf->SetFont('Arial','',12);
$pdf->SetTextColor(0,0,0);
$pdf->Cell(0,10,"Email: ".$user['email'],0,1);
$pdf->Cell(0,10,"Téléphone: ".$user['phone'],0,1);
$pdf->Cell(0,10,"Adresse: ".$user['address'],0,1);

$pdf->Ln(10);

// Compétences
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"Compétences",0,1);
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,8,$user['skills']);

$pdf->Ln(5);

// Education
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"Education",0,1);
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,8,$user['education']);

$pdf->Ln(5);

// Expérience
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,"Expérience",0,1);
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(0,8,$user['experience']);

// إخراج PDF مباشرة للتحميل
$pdf->Output("D","CV_".$user['name'].".pdf");