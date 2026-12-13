<?php
require_once "config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $region = trim($_POST["region"] ?? "");
    $pays = trim($_POST["pays"] ?? "");
    $type = trim($_POST["type_boisson"] ?? "");
    $description = trim($_POST["description_boisson"] ?? "");
    $degre = $_POST["degre_alcool"] ?? "";

    if ($nom === "" || $type === "") {

        $message = "Le nom et le type de boisson sont obligatoires.";

    } elseif (
        $degre !== "" &&
        (!is_numeric($degre) || $degre < 0 || $degre > 99.99)
    ) {

        $message = "Le degré d'alcool doit être un nombre valide.";

    } else {

        try {

            $sql = "INSERT INTO Boisson
                    (nom, region, pays, type_boisson,
                     description_boisson, degre_alcool)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $nom,
                $region ?: null,
                $pays ?: null,
                $type,
                $description ?: null,
                $degre !== "" ? $degre : null
            ]);

            $message = "Boisson ajoutée avec succès !";

        } catch (PDOException $e) {

            $message = "Une erreur est survenue lors de l'ajout.";

        }
    }
}

// Récupération des boissons
$sql = "SELECT * FROM Boisson ORDER BY nom";
$stmt = $pdo->query($sql);
$boissons = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une boisson</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>

<body>
    
    <?php include "menu.php"; ?>

    <h1>Ajouter une boisson</h1>

    <?php if ($message !== ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="ajout_boisson.php">

        <label for="nom">Nom de la boisson :</label>
        <input type="text" name="nom" id="nom"
               maxlength="100" required>

        <br><br>

        <label for="region">Région :</label>
        <input type="text" name="region" id="region"
               maxlength="100">

        <br><br>

        <label for="pays">Pays :</label>
        <input type="text" name="pays" id="pays"
               maxlength="100">

        <br><br>

        <label for="type_boisson">Type de boisson :</label>

        <input type="text" name="type_boisson" id="type_boisson"
               maxlength="100">


        <br><br>

        <label for="description_boisson">Description :</label>
        <br>
        <textarea name="description_boisson"
                  id="description_boisson"
                  maxlength="500"
                  rows="4"
                  cols="40"></textarea>

        <br><br>

        <label for="degre_alcool">Degré d'alcool (%) :</label>
        <input type="number" inputmode="decimal"
               name="degre_alcool"
               id="degre_alcool"
               min="0"
               max="99.99"
               step="0.01">

        <br><br>

        <button type="submit">Ajouter la boisson</button>

    </form>

    <hr>

    <h2>Boissons enregistrées</h2>

    <?php if (count($boissons) > 0): ?>

        <table border="1" cellpadding="8">

            <tr class="entetes">
                <th scope="col">Nom</th>
                <th scope="col">Région</th>
                <th scope="col">Pays</th>
                <th scope="col">Type</th>
                <th scope="col">Degré d'alcool</th>
            </tr>

            <?php foreach ($boissons as $boisson): ?>

                <tr>
                    <td data-label="Nom"><?= htmlspecialchars($boisson["nom"]) ?></td>
                    <td data-label="Région"><?= htmlspecialchars($boisson["region"] ?? "") ?></td>
                    <td data-label="Pays"><?= htmlspecialchars($boisson["pays"] ?? "") ?></td>
                    <td data-label="Type"><?= htmlspecialchars($boisson["type_boisson"]) ?></td>
                    <td data-label="Degré d'alcool"><?= htmlspecialchars($boisson["degre_alcool"] ?? "") ?></td>
                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <p>Aucune boisson enregistrée.</p>

    <?php endif; ?>

    <br>

</body>
</html>
