<?php
require 'connectBD.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM exercice WHERE id = ?");
    if ($stmt->execute([$_GET['id']])) {
        $_SESSION['message'] = "L'exercice a été supprimé avec succès";
    } else {
        $_SESSION['message'] = "Erreur lors de la suppression";
    }
}

header("Location: ajouter.php");
exit();
?>