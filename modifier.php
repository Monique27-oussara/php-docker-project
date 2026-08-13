<?php
require 'connectBD.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM exercice WHERE id = ?");
$stmt->execute([$id]);
$ex = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE exercice SET titre=?, auteur=?, date_creation=? WHERE id=?");
    if ($stmt->execute([$_POST['titre'], $_POST['auteur'], $_POST['date_creation'], $id])) {
        $_SESSION['message'] = "L'exercice a été modifié avec succès";
        header("Location: ajouter.php");
        exit();
    }
}
?>

<fieldset>
    <legend>Modifier un exercice</legend>
    <form method="POST">
        Titre : <input type="text" name="titre" value="<?= htmlspecialchars($ex['titre']) ?>"><br><br>
        Auteur : <input type="text" name="auteur" value="<?= htmlspecialchars($ex['auteur']) ?>"><br><br>
        Date : <input type="date" name="date_creation" value="<?= $ex['date_creation'] ?>"><br><br>
        <input type="submit" value="Modifier">
    </form>
</fieldset>