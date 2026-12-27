<?php

require_once __DIR__ . '/../config/db.php';

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1
        ]
    ]
);

if ($id === false) {
    http_response_code(400);
    exit('Invalid vehicle ID.');
}

try {
    $stm = db()->prepare(
        'SELECT COUNT(*)
         FROM reservations
         WHERE vehicule_id = :id'
    );

    $stm->execute([
        ':id' => $id
    ]);

    $reservation = $stm->fetchColumn();

    if ($reservation > 0) {
        exit('Cannot delete this vehicle because reservations exist.');
    }

    $stm = db()->prepare(
        'DELETE FROM vehicules WHERE id = :id'
    );

    $stm->execute([
        ':id' => $id
    ]);

    redirect('index.php');

} catch (Throwable $error) {
    error_log('Vehicle deletion error: ' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later.');
}