<?php
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $typeCuisine = trim($_POST["type_cuisine"] ?? "");
    $description = trim($_POST["description_plat"] ?? "");

    if ($nom === "") {

        $message = "Le nom du plat est obligatoire.";

    } else {

        try {

            $sql = "INSERT INTO Plat
                    (nom, type_cuisine, description_plat)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $nom,
                $typeCuisine ?: null,
                $description ?: null
            ]);

            $message = "Plat ajouté avec succès !";

        } catch (PDOException $e) {

            $message = "Une erreur est survenue lors de l'ajout.";

        }
    }
}

// Récupération des plats enregistrés
$sql = "SELECT * FROM Plat ORDER BY nom";
$stmt = $pdo->query($sql);
$plats = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un plat</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>

<body>

    <?php include "menu.php"; ?>

    <h1>Ajouter un plat</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="ajout_plat.php">

        <label for="nom">Nom du plat :</label>

        <input
            type="text"
            name="nom"
            id="nom"
            maxlength="100"
            required
        >

        <br><br>

        <label for="type_cuisine">Type de cuisine :</label>

        <input
            type="text"
            name="type_cuisine"
            id="type_cuisine"
            maxlength="100"
            required
        >

        <br><br>

        <label for="description_plat">Description du plat :</label>

        <br>

        <textarea
            name="description_plat"
            id="description_plat"
            maxlength="500"
            rows="4"
            cols="40"
        ></textarea>

        <br><br>

        <button type="submit">Ajouter le plat</button>

    </form>

    <hr>

    <h2>Plats enregistrés</h2>

    <?php if (count($plats) > 0): ?>

        <table border="1" cellpadding="8">

            <tr class="entetes">
                <th scope="col">Nom</th>
                <th scope="col">Type de cuisine</th>
                <th scope="col">Description</th>
            </tr>

            <?php foreach ($plats as $plat): ?>

                <tr>

                    <td data-label="Nom">
                        <?= htmlspecialchars($plat["nom"]) ?>
                    </td>

                    <td data-label="Type de cuisine">
                        <?= htmlspecialchars($plat["type_cuisine"] ?? "") ?>
                    </td>

                    <td data-label="Description">
                        <?= htmlspecialchars($plat["description_plat"] ?? "") ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Aucun plat enregistré.</p>

    <?php endif; ?>

    <br>

</body>
</html>
