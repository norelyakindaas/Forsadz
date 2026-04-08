<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$other_id = intval($_GET['user_id']);

/* تحويل الرسائل كمقروءة */
$conn->query("UPDATE messages SET is_read=1 WHERE receiver_id=$user_id AND sender_id=$other_id");

/* جلب الرسائل */
$res = $conn->query("
SELECT * FROM messages
WHERE (sender_id=$user_id AND receiver_id=$other_id)
OR (sender_id=$other_id AND receiver_id=$user_id)
ORDER BY created_at ASC
");

while($m = $res->fetch_assoc()){
    $class = ($m['sender_id']==$user_id) ? "sent" : "received";
    $msgText = $m['message'] ? base64_decode($m['message']) : "";
    echo "<div class='msg $class'>";
    if($msgText) echo htmlspecialchars($msgText);
    if($m['image']) echo "<br><img src='uploads/".$m['image']."' width='120'>";
    if($m['voice']) echo "<br><audio controls src='uploads/".$m['voice']."'></audio>";
    if($m['sender_id']==$user_id){
        echo $m['is_read'] ? "<br>✔✔" : "<br>✔";
    }
    echo "</div>";
}
?>