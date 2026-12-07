
<?php
require_once "config.php";

// Récupération de tous les plats
$sql = "SELECT * FROM Plat ORDER BY nom";
$stmt = $pdo->query($sql);
$plats = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Initialisation
$accords = [];
$platSelectionne = null;
$platId = null;

// Vérification du plat sélectionné
if (isset($_GET["plat_id"]) && (int) $_GET["plat_id"] > 0) {

    $platId = (int) $_GET["plat_id"];

    // Récupération du plat sélectionné
    $sql = "SELECT * FROM Plat WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$platId]);

    $platSelectionne = $stmt->fetch(PDO::FETCH_ASSOC);

    // Récupération des boissons associées au plat
    if ($platSelectionne) {

        $sql = "
            SELECT
                Boisson.nom AS nom_boisson,
                Boisson.region,
                Boisson.pays,
                Boisson.type_boisson,
                Boisson.degre_alcool,
                Boisson.description_boisson,
                Accord.description_accord
            FROM Accord
            INNER JOIN Boisson
                ON Accord.id_boisson = Boisson.id
            WHERE Accord.id_plat = ?
            ORDER BY Boisson.nom
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$platId]);

        $accords = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Fonction pour sécuriser l'affichage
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
    <link rel="stylesheet" href="style.css?v=2">

    <title>Visualisation des accords</title>
</head>

<body>

    <?php include "menu.php"; ?>

    <div class="container">

        <h1>Recherche des accords</h1>

        <form method="GET" action="index.php">

            <label for="plat_id">Sélectionnez un plat :</label>

            <select name="plat_id" id="plat_id" required>

                <option value="">-- Choisir un plat --</option>

                <?php foreach ($plats as $plat): ?>

                    <option
                        value="<?= e($plat["id"]) ?>"
                        <?= ($platId == $plat["id"]) ? "selected" : "" ?>
                    >
                        <?= e($plat["nom"]) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">Rechercher</button>

        </form>

        <?php if ($platSelectionne): ?>

            <h2>
                Accords pour :
                <?= e($platSelectionne["nom"]) ?>
            </h2>

            <?php if (count($accords) > 0): ?>

                <?php foreach ($accords as $accord): ?>

                    <div class="accord">

                        <h3>
                            <?= e($accord["nom_boisson"]) ?>
                        </h3>

                        <p>
                            <strong>Type :</strong>
                            <?= e($accord["type_boisson"]) ?>
                        </p>

                        <p>
                            <strong>Région :</strong>
                            <?= e($accord["region"] ?: "Non renseignée") ?>
                        </p>

                        <p>
                            <strong>Pays :</strong>
                            <?= e($accord["pays"] ?: "Non renseigné") ?>
                        </p>

                        <p>
                            <strong>Degré d'alcool :</strong>
                            <?= e($accord["degre_alcool"] !== null
                                ? $accord["degre_alcool"] . " %"
                                : "Non renseigné") ?>
                        </p>

                        <p>
                            <strong>Description de la boisson :</strong>
                            <?= e($accord["description_boisson"] ?: "Aucune description") ?>
                        </p>

                        <p class="description">
                            <strong>Description de l'accord :</strong><br>
                            <?= e($accord["description_accord"] ?: "Aucune description") ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Aucun accord trouvé pour ce plat.</p>

            <?php endif; ?>

        <?php elseif ($platId !== null): ?>

            <p>Le plat sélectionné n'existe pas.</p>

        <?php endif; ?>

    </div>

</body>
</html>
