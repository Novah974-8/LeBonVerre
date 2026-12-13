<?php
require_once 'config.php';

// Récupération des accords disponibles
$sqlAccords = "
    SELECT
        Accord.id_boisson,
        Accord.id_plat,
        Plat.nom AS nom_plat,
        Boisson.nom AS nom_boisson
    FROM Accord
    JOIN Plat ON Accord.id_plat = Plat.id
    JOIN Boisson ON Accord.id_boisson = Boisson.id
    ORDER BY Plat.nom, Boisson.nom
";

$stmtAccords = $pdo->query($sqlAccords);
$accords = $stmtAccords->fetchAll(PDO::FETCH_ASSOC);

$erreur = "";

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $selection = explode("-", $_POST["accord"] ?? "", 2);

    $idBoisson = isset($selection[0]) ? (int) $selection[0] : 0;
    $idPlat = isset($selection[1]) ? (int) $selection[1] : 0;

    $note = filter_var(
        $_POST["note"] ?? null,
        FILTER_VALIDATE_INT
    );

    $commentaire = trim($_POST["commentaire"] ?? "");

    // Vérification des données
    if ($idBoisson <= 0 || $idPlat <= 0) {
        $erreur = "Veuillez sélectionner un accord valide.";
    } elseif ($note === false || $note < 1 || $note > 5) {
        $erreur = "La note doit être comprise entre 1 et 5.";
    } elseif (strlen($commentaire) > 500) {
        $erreur = "Le commentaire ne doit pas dépasser 500 caractères.";
    } else {

        // Vérifier que l'accord existe
        $verification = $pdo->prepare("
            SELECT 1
            FROM Accord
            WHERE id_boisson = ? AND id_plat = ?
        ");

        $verification->execute([$idBoisson, $idPlat]);

        if (!$verification->fetchColumn()) {
            $erreur = "Cet accord n'existe pas.";
        } else {

            // Insertion de la note
            $sql = "
                INSERT INTO Note_Accord
                (note, commentaire, id_accord_boisson, id_accord_plat)
                VALUES (?, ?, ?, ?)
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $note,
                $commentaire !== "" ? $commentaire : null,
                $idBoisson,
                $idPlat
            ]);

            // Redirection après enregistrement
            header("Location: ajout_note_accord.php?success=1");
            exit;
        }
    }
}

// Récupération des notes enregistrées
$sqlNotes = "
    SELECT
        Note_Accord.id,
        Note_Accord.note,
        Note_Accord.commentaire,
        Plat.nom AS nom_plat,
        Boisson.nom AS nom_boisson
    FROM Note_Accord
    JOIN Accord
        ON Note_Accord.id_accord_boisson = Accord.id_boisson
        AND Note_Accord.id_accord_plat = Accord.id_plat
    JOIN Plat ON Accord.id_plat = Plat.id
    JOIN Boisson ON Accord.id_boisson = Boisson.id
    ORDER BY Note_Accord.id DESC
";

$stmtNotes = $pdo->query($sqlNotes);
$notes = $stmtNotes->fetchAll(PDO::FETCH_ASSOC);

function e($valeur) {
    return htmlspecialchars(
        (string) ($valeur ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter un accord</title>
    <link rel="stylesheet" href="style.css?v=3">

</head>

<body>

<?php include "menu.php"; ?>

<div class="container">

    <h1>Noter un accord</h1>

    <?php if (isset($_GET["success"])): ?>
        <div class="success">
            Votre note a bien été enregistrée !
        </div>
    <?php endif; ?>

    <?php if ($erreur !== ""): ?>
        <div class="error">
            <?= e($erreur) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label for="accord">Choisir un accord :</label>

        <select name="accord" id="accord" required>
            <option value="">-- Sélectionner un accord --</option>

            <?php foreach ($accords as $accord): ?>
                <option value="<?= e($accord["id_boisson"] . "-" . $accord["id_plat"]) ?>">
                    <?= e($accord["nom_plat"]) ?>
                    avec
                    <?= e($accord["nom_boisson"]) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label for="note">Note (de 1 à 5) :</label>

        <select name="note" id="note" required>

            <option value="">-- Choisir une note --</option>
            <option value="1">⭐ 1/5</option>
            <option value="2">⭐⭐ 2/5</option>
            <option value="3">⭐⭐⭐ 3/5</option>
            <option value="4">⭐⭐⭐⭐ 4/5</option>
            <option value="5">⭐⭐⭐⭐⭐ 5/5</option>

        </select>

        <label for="commentaire">Commentaire :</label>

        <textarea
            name="commentaire"
            id="commentaire"
            rows="4"
            maxlength="500"
            placeholder="Donnez votre avis sur cet accord..."
        ></textarea>

        <button type="submit">Enregistrer la note</button>

    </form>

    <h2>Notes des accords enregistrées</h2>

    <?php if (count($notes) > 0): ?>

        <table>
            <thead>
                <tr class="entetes">
                    <th scope="col">Plat</th>
                    <th scope="col">Boisson</th>
                    <th scope="col">Note</th>
                    <th scope="col">Commentaire</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($notes as $note): ?>
                    <tr>
                        <td data-label="Plat"><?= e($note["nom_plat"]) ?></td>
                        <td data-label="Boisson"><?= e($note["nom_boisson"]) ?></td>
                        <td data-label="Note"><?= e($note["note"]) ?>/5</td>
                        <td data-label="Commentaire"><?= e($note["commentaire"]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <p>Aucune note n'a encore été enregistrée.</p>

    <?php endif; ?>

</div>

</body>
</html>
