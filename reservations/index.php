<?php

require_once __DIR__ . '/../config/db.php';

try {
    $stm = db()->prepare(
        'SELECT
            reservations.id,
            clients.nom,
            clients.prenom,
            vehicules.immatriculation,
            reservations.creation_date,
            reservations.date_debut,
            reservations.date_fin,
            reservations.prix_jour_centimes,
            reservations.caution_centimes,
            reservations.status
         FROM reservations
         INNER JOIN clients
            ON reservations.id_client = clients.id
         INNER JOIN vehicules
            ON reservations.vehicule_id = vehicules.id
         ORDER BY reservations.id DESC'
    );

    $stm->execute();

    $reservations = $stm->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $error) {
    error_log('Reservations listing error: ' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Reservations</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <h1>Reservations</h1>

    <a href="create.php" class="btn">+ Add Reservation</a>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Vehicle</th>
                    <th>Start date</th>
                    <th>End date</th>
                    <th>Daily price</th>
                    <th>Total price</th>
                    <th>Deposit</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <?php
                        $start = new DateTime($reservation['date_debut']);
                        $end = new DateTime($reservation['date_fin']);
                        $days = $start->diff($end)->days;

                        $totalPrice = $reservation['prix_jour_centimes'] * $days;
                    ?>

                    <tr>
                        <td><?= e($reservation['id']) ?>
                            <a href="edit.php?id=<?= e($reservation['id']) ?>">Edit</a>

                        </td>

                        <td>
                            <?= e($reservation['prenom']) ?>
                            <?= e($reservation['nom']) ?>
                        </td>

                        <td><?= e($reservation['immatriculation']) ?></td>

                        <td><?= e($reservation['date_debut']) ?></td>
                        <td><?= e($reservation['date_fin']) ?></td>

                        <td><?= e($reservation['prix_jour_centimes'] / 100) ?> MAD</td>

                        <td><?= e($totalPrice / 100) ?> MAD</td>

                        <td><?= e($reservation['caution_centimes'] / 100) ?> MAD</td>

                        <td><?= e($reservation['status']) ?></td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>