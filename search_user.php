<?php
session_start();
include "db.php";
if(!isset($_SESSION['user_id'])) header("Location: index.php");

$current_user = $_SESSION['user_id'];
?>

<h2>Recherche Utilisateur</h2>
<form method="GET">
<input type="text" name="search" placeholder="Prénom ou Nom">
<button type="submit">Rechercher</button>
</form>

<?php
if(isset($_GET['search'])){
    $search = "%".$_GET['search']."%";
    $stmt = $conn->prepare("
        SELECT id, first_name, last_name 
        FROM users 
        WHERE (first_name LIKE ? OR last_name LIKE ?) AND id != ?
    ");
    $stmt->bind_param("ssi", $search, $search, $current_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while($row = $result->fetch_assoc()){
        echo "<p>".$row['first_name']." ".$row['last_name']." 
              <a href='chat.php?user=".$row['id']."'>Message</a></p>";
    }
}
?>