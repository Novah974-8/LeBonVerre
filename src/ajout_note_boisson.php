<?php
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $idBoisson = (int) ($_POST["id_boisson"] ?? 0);
    $note = (int) ($_POST["note"] ?? 0);
    $commentaire = trim($_POST["commentaire"] ?? "");

    if ($idBoisson <= 0 || $note < 1 || $note > 5) {

        $message = "Veuillez sélectionner une boisson et une note entre 1 et 5.";

    } else {

        try {

            // Vérifier que la boisson existe
            $sql = "SELECT id FROM Boisson WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$idBoisson]);

            if (!$stmt->fetch()) {

                $message = "Cette boisson n'existe pas.";

            } else {

                // Enregistrer la note
                $sql = "INSERT INTO Note_Boisson
                        (note, commentaire, id_boisson)
                        VALUES (?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $note,
                    $commentaire ?: null,
                    $idBoisson
                ]);

                $message = "Votre note a été enregistrée !";
            }

        } catch (PDOException $e) {

            $message = "Une erreur est survenue lors de l'enregistrement.";

        }
    }
}

// Récupération des boissons
$sql = "SELECT * FROM Boisson ORDER BY nom";
$stmt = $pdo->query($sql);
$boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupération des notes existantes
$sql = "
    SELECT
        Note_Boisson.id,
        Note_Boisson.note,
        Note_Boisson.commentaire,
        Boisson.nom AS nom_boisson
    FROM Note_Boisson
    JOIN Boisson ON Note_Boisson.id_boisson = Boisson.id
    ORDER BY Note_Boisson.id DESC
";

$stmt = $pdo->query($sql);
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une boisson</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>

<body>

    <?php include "menu.php"; ?>

    <h1>Noter une boisson</h1>

    <p>
        Donnez votre avis sur les boissons disponibles !
    </p>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <h2>Ajouter une note</h2>

    <form method="POST" action="ajout_note_boisson.php">

        <label for="id_boisson">Choisir une boisson :</label>

        <select name="id_boisson" id="id_boisson" required>

            <option value="">-- Sélectionner une boisson --</option>

            <?php foreach ($boissons as $boisson): ?>

                <option value="<?= $boisson["id"] ?>">
                    <?= htmlspecialchars($boisson["nom"]) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="note">Votre note :</label>

        <select name="note" id="note" required>

            <option value="">-- Choisir une note --</option>
            <option value="1">⭐ 1/5</option>
            <option value="2">⭐⭐ 2/5</option>
            <option value="3">⭐⭐⭐ 3/5</option>
            <option value="4">⭐⭐⭐⭐ 4/5</option>
            <option value="5">⭐⭐⭐⭐⭐ 5/5</option>

        </select>

        <br><br>

        <label for="commentaire">Commentaire :</label>

        <br>

        <textarea
            name="commentaire"
            id="commentaire"
            maxlength="500"
            rows="4"
            cols="40"
            placeholder="Donnez votre avis sur cette boisson..."
        ></textarea>

        <br><br>

        <button type="submit">Enregistrer ma note</button>

    </form>

    <hr>

    <h2>Notes enregistrées</h2>

    <?php if (count($notes) > 0): ?>

        <table border="1" cellpadding="8">

            <tr class="entetes">
                <th scope="col">Boisson</th>
                <th scope="col">Note</th>
                <th scope="col">Commentaire</th>
            </tr>

            <?php foreach ($notes as $ligne): ?>

                <tr>

                    <td data-label="Boisson">
                        <?= htmlspecialchars($ligne["nom_boisson"]) ?>
                    </td>

                    <td data-label="Note">
                        <?= htmlspecialchars($ligne["note"]) ?>/5
                    </td>

                    <td data-label="Commentaire">
                        <?= htmlspecialchars($ligne["commentaire"] ?? "") ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Aucune note enregistrée pour le moment.</p>

    <?php endif; ?>

    <br>

</body>
</html>
