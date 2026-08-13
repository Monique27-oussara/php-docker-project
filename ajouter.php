<?php
require 'connectBD.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['envoyer'])) {
    $titre = $_POST['titre'];
    $auteur = $_POST['auteur'];
    $date = $_POST['date_creation'];

    if (!empty($titre) && !empty($auteur) && !empty($date)) {
        $stmt = $pdo->prepare("INSERT INTO exercice (titre, auteur, date_creation) VALUES (?, ?, ?)");
        $stmt->execute([$titre, $auteur, $date]);
        $_SESSION['message'] = "L'exercice a été ajouté avec succès";
    }
}


$exercices = $pdo->query("SELECT * FROM exercice ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>IAI-Togo - Gestion Exercices</title>
    <style>
        .msg { background: #333; color: #fff; padding: 10px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #777; color: white; }
    </style>
</head>
<body>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="msg"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <fieldset>
        <legend>Ajouter un exercice</legend>
        <form method="POST">
            Titre de l'exercice : <input type="text" name="titre" required><br><br>
            Auteur de l'exercice : <input type="text" name="auteur" required><br><br>
            Date création : <input type="date" name="date_creation" required><br><br>
            <input type="submit" name="envoyer" value="Envoyer">
        </form>
    </fieldset>

    <table border="1">
        <thead>
            <tr>
                <th>id</th><th>titre</th><th>auteur</th><th>date</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($exercices as $ex): ?>
            <tr>
                <td><?= $ex['id'] ?></td>
                <td><?= htmlspecialchars($ex['titre']) ?></td>
                <td><?= htmlspecialchars($ex['auteur']) ?></td>
                <td><?= $ex['date_creation'] ?></td>
                <td>
                    <a href="modifier.php?id=<?= $ex['id'] ?>">Modifier</a> |
                    <a href="supprimer.php?id=<?= $ex['id'] ?>" onclick="return confirm('Vous voulez vraiment supprimer cet exercice ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>