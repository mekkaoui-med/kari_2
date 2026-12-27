
<?php

require_once __DIR__ . '/../config/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Validate client ID
    $id_client = filter_var(
        $_POST['id_client'] ?? '',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id_client === false) {
        $errors[] = 'Please select a valid client.';
    }

    // 2. Validate vehicle ID
    $vehicule_id = filter_var(
        $_POST['vehicule_id'] ?? '',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($vehicule_id === false) {
        $errors[] = 'Please select a valid vehicle.';
    }

    // 3. Retrieve date inputs
    $start_input = $_POST['date_debut'] ?? '';
    $end_input = $_POST['date_fin'] ?? '';

    // 4. Convert inputs into DateTime objects
    $date_debut = DateTime::createFromFormat(
        '!Y-m-d',
        $start_input
    );

    $date_fin = DateTime::createFromFormat(
        '!Y-m-d',
        $end_input
    );

    // 5. Validate date formats
    if (
        !$date_debut ||
        $date_debut->format('Y-m-d') !== $start_input
    ) {
        $errors[] = 'Invalid start date.';
    }

    if (
        !$date_fin ||
        $date_fin->format('Y-m-d') !== $end_input
    ) {
        $errors[] = 'Invalid end date.';
    }

    // 6. Validate date order
    if (
        $date_debut !== false &&
        $date_fin !== false &&
        $date_fin <= $date_debut
    ) {
        $errors[] = 'The end date must be after the start date.';
    }
    
    $caution_centimes = filter_var(
    $_POST['caution_centimes'] ?? '',
    FILTER_VALIDATE_INT
    );

    if (
        $caution_centimes === false ||
        $caution_centimes < 0 ||
        $caution_centimes > 500000
    ) {
        $errors[] = 'The deposit must be between 0 and 500000 centimes.';
    }

    $allowed_statuses = [
    'en_attente',
    'confirmee',
    'en_cours',
    'terminee',
    'annulee'
];
    $status = $_POST['status'] ?? '';

    if (!in_array($status, $allowed_statuses, true)) {
        $errors[] = 'Invalid reservation status.';
    }

    if (empty($errors)) {

    // Check whether the client exists
    $stm = db()->prepare(
        'SELECT id FROM clients WHERE id = :id'
    );

    $stm->execute(['id' => $id_client]);

    if (!$stm->fetch()) {
        $errors[] = 'The selected client does not exist.';
    }

    // Check whether the vehicle exists
    $stm = db()->prepare(
        'SELECT id FROM vehicules WHERE id = :id'
    );

    $stm->execute(['id' => $vehicule_id]);

    if (!$stm->fetch()) {
        $errors[] = 'The selected vehicle does not exist.';
    }
    $stm = db()->prepare(
    'SELECT prix_jour_centimes
     FROM vehicules
     WHERE id = :id'
    );

    $stm->execute(['id' => $vehicule_id]);

    $vehicule = $stm->fetch(PDO::FETCH_ASSOC);

    $prix_jour_centimes = (int) $vehicule['prix_jour_centimes'];

    $nombre_jours = $date_debut->diff($date_fin)->days;

    $prix_total_centimes = $prix_jour_centimes * $nombre_jours;

    if (empty($errors)) {

    try {
        $stm = db()->prepare(
            'INSERT INTO reservations (
                id_client,
                vehicule_id,
                creation_date,
                date_debut,
                date_fin,
                prix_jour_centimes,
                caution_centimes,
                status
            )
            VALUES (
                :id_client,
                :vehicule_id,
                CURRENT_DATE,
                :date_debut,
                :date_fin,
                :prix_jour_centimes,
                :caution_centimes,
                :status
            )'
        );

        $stm->execute([
            'id_client' => $id_client,
            'vehicule_id' => $vehicule_id,
            'date_debut' => $date_debut->format('Y-m-d'),
            'date_fin' => $date_fin->format('Y-m-d'),
            'prix_jour_centimes' => $prix_jour_centimes,
            'caution_centimes' => $caution_centimes,
            'status' => $status
        ]);

        redirect('index.php');

    } catch (PDOException $error) {

        error_log('Reservation creation error: ' . $error->getMessage());

        if ($error->getCode() === '23505') {
            $errors[] = 'This client already has a reservation starting on this date.';
        } else {
            $errors[] = 'Unable to create the reservation. Please try again.';
        }
    }
}
}
}

// 7. Retrieve clients and vehicles
try {

    $stm = db()->prepare(
        'SELECT id, nom, prenom
         FROM clients
         ORDER BY nom ASC'
    );

    $stm->execute();
    $clients = $stm->fetchAll(PDO::FETCH_ASSOC);

    $stm = db()->prepare(
        'SELECT id, immatriculation, marque, modele, prix_jour_centimes
         FROM vehicules
         ORDER BY immatriculation ASC'
    );

    $stm->execute();
    $vehicules = $stm->fetchAll(PDO::FETCH_ASSOC);

} catch (Throwable $error) {

    error_log('Reservation form retrieval error: ' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later.');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Create Reservation</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h1>Create Reservation</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="create.php">

        <label for="id_client">Client</label>
        <select name="id_client" id="id_client" required>
            <option value="">Select a client</option>

            <?php foreach ($clients as $client): ?>
                <option value="<?= e($client['id']) ?>">
                    <?= e($client['prenom'] . ' ' . $client['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="vehicule_id">Vehicle</label>
        <select name="vehicule_id" id="vehicule_id" required>
            <option value="">Select a vehicle</option>

            <?php foreach ($vehicules as $vehicule): ?>
                <option value="<?= e($vehicule['id']) ?>">
                    <?= e(
                        $vehicule['immatriculation'] . ' - ' .
                        $vehicule['marque'] . ' ' .
                        $vehicule['modele']
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="date_debut">Start date</label>
        <input type="date" name="date_debut" id="date_debut" required>

        <label for="date_fin">End date</label>
        <input type="date" name="date_fin" id="date_fin" required>

        <label for="caution_centimes">Deposit (centimes)</label>
        <input
            type="number"
            name="caution_centimes"
            id="caution_centimes"
            min="0"
            max="500000"
            required
        >
        <label for="daily_price">Daily price</label>
        <input 
        type="number"
        name = "daily_price"
        id="daily_price"
        min=0
        max= "80000"
        require
        >

        <label for="status">Status</label>
        <select name="status" id="status" required>
            <option value="en_attente">Pending</option>
            <option value="confirmee">Confirmed</option>
            <option value="en_cours">In progress</option>
            <option value="terminee">Completed</option>
            <option value="annulee">Cancelled</option>
        </select>

        <button type="submit">Create Reservation</button>
        <a href="index.php">Cancel</a>

    </form>

</body>
</html>
