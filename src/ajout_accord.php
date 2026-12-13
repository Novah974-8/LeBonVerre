<?php
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $idBoisson = (int) ($_POST["id_boisson"] ?? 0);
    $idPlat = (int) ($_POST["id_plat"] ?? 0);
    $description = trim($_POST["description_accord"] ?? "");

    if ($idBoisson <= 0 || $idPlat <= 0) {

        $message = "Veuillez sélectionner un plat et une boisson.";

    } else {

        try {

            // Insertion de l'accord
            $sql = "INSERT INTO Accord
                    (id_boisson, id_plat, description_accord)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $idBoisson,
                $idPlat,
                $description ?: null
            ]);

            $message = "Accord ajouté avec succès !";

        } catch (PDOException $e) {

            $message = "Cet accord existe déjà ou une erreur est survenue.";

        }
    }
}

// Récupération des plats
$sql = "SELECT * FROM Plat ORDER BY nom";
$stmt = $pdo->query($sql);
$plats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupération des boissons
$sql = "SELECT * FROM Boisson ORDER BY nom";
$stmt = $pdo->query($sql);
$boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupération des accords existants
$sql = "
    SELECT
        Accord.id_plat,
        Accord.id_boisson,
        Accord.description_accord,
        Plat.nom AS nom_plat,
        Boisson.nom AS nom_boisson
    FROM Accord
    JOIN Plat ON Accord.id_plat = Plat.id
    JOIN Boisson ON Accord.id_boisson = Boisson.id
    ORDER BY Plat.nom, Boisson.nom
";

$stmt = $pdo->query($sql);
$accords = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un accord</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>

<body>

    <?php include "menu.php"; ?>

    <h1>Ajouter un accord</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="ajout_accord.php">

        <label for="id_plat">Choisir un plat :</label>

        <select name="id_plat" id="id_plat" required>

            <option value="">-- Sélectionner un plat --</option>

            <?php foreach ($plats as $plat): ?>

                <option value="<?= $plat["id"] ?>">
                    <?= htmlspecialchars($plat["nom"]) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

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

        <label for="description_accord">
            Description de l'accord :
        </label>

        <br>

        <textarea
            name="description_accord"
            id="description_accord"
            maxlength="500"
            rows="4"
            cols="40"
            placeholder="Pourquoi cet accord fonctionne-t-il ?"
        ></textarea>

        <br><br>

        <button type="submit">Ajouter l'accord</button>

    </form>

    <hr>

    <h2>Accords enregistrés</h2>

    <?php if (count($accords) > 0): ?>

        <table border="1" cellpadding="8">

            <tr class="entetes">
                <th scope="col">Plat</th>
                <th scope="col">Boisson</th>
                <th scope="col">Description</th>
            </tr>

            <?php foreach ($accords as $accord): ?>

                <tr>

                    <td data-label="Plat">
                        <?= htmlspecialchars($accord["nom_plat"]) ?>
                    </td>

                    <td data-label="Boisson">
                        <?= htmlspecialchars($accord["nom_boisson"]) ?>
                    </td>

                    <td data-label="Description">
                        <?= htmlspecialchars(
                            $accord["description_accord"] ?? ""
                        ) ?>
                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Aucun accord enregistré.</p>

    <?php endif; ?>

</body>
</html>
