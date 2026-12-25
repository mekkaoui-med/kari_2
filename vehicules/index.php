
<?php
require_once __DIR__ . '/../config/db.php';

try {
    $stm = db()->prepare(
        'SELECT
            id,
            immatriculation,
            marque,
            modele,
            annee,
            carburant,
            couleur,
            prix_jour_centimes,
            kilometrage
         FROM vehicules
         ORDER BY id DESC'
    );

    $stm->execute();
    $vehicules = $stm->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $error) {
    error_log('Vehicles listing error: ' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later.');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Vehicles</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <h1>Vehicles</h1>

    <a href="create.php" class="btn">+ Add Vehicle</a>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Registration</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Year</th>
                    <th>Fuel</th>
                    <th>Color</th>
                    <th>Daily price (centimes)</th>
                    <th>Mileage</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($vehicules as $vehicule): ?>
                    <tr>
                        <td><?= e($vehicule['id']) ?></td>
                        <td><?= e($vehicule['immatriculation']) ?></td>
                        <td><?= e($vehicule['marque']) ?></td>
                        <td><?= e($vehicule['modele']) ?></td>
                        <td><?= e($vehicule['annee']) ?></td>
                        <td><?= e($vehicule['carburant'] ?? '') ?></td>
                        <td><?= e($vehicule['couleur'] ?? '') ?></td>
                        <td><?= e($vehicule['prix_jour_centimes']) ?></td>
                        <td><?= e($vehicule['kilometrage'] ?? '') ?></td>
                        <td>
                            <a href="edit.php?id=<?= e($vehicule['id']) ?>">Edit</a>
                            <a href="delete.php?id=<?= e($vehicule['id']) ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
