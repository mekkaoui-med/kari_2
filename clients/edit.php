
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
    exit('Invalid client ID.');
}

try {
    $stmt = db()->prepare(
        'SELECT id, nom, prenom, telephone, email, ville, date_permis
         FROM clients
         WHERE id = :id'
    );

    $stmt->execute([':id' => $id]);

    $client = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$client) {
        http_response_code(404);
        exit('Client not found.');
    }

} catch (Throwable $error) {
    error_log('Client retrieval error: ' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later.');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $date_permis = trim($_POST['date_permis'] ?? '');

    $client['nom'] = $nom;
    $client['prenom'] = $prenom;
    $client['telephone'] = $telephone;
    $client['email'] = $email;
    $client['ville'] = $ville;
    $client['date_permis'] = $date_permis;

    if (mb_strlen($nom, 'UTF-8') < 2 || mb_strlen($nom, 'UTF-8') > 40) {
        $errors[] = 'Last name must contain between 2 and 40 characters.';
    }

    if (mb_strlen($prenom, 'UTF-8') < 2 || mb_strlen($prenom, 'UTF-8') > 40) {
        $errors[] = 'First name must contain between 2 and 40 characters.';
    }

    if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
        $errors[] = 'Telephone must contain exactly 10 digits and start with 06.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email, 'UTF-8') > 50) {
        $errors[] = 'Please enter a valid email address (maximum 50 characters).';
    }

    if (mb_strlen($ville, 'UTF-8') < 2 || mb_strlen($ville, 'UTF-8') > 20) {
        $errors[] = 'City must contain between 2 and 20 characters.';
    }

    if ($date_permis !== '') {
        $date = DateTime::createFromFormat('!Y-m-d', $date_permis);

        if (!$date || $date->format('Y-m-d') !== $date_permis) {
            $errors[] = 'Driving license date must be a valid date.';
        }
    }
    if (empty($errors)) {
    try {
        $stmt = db()->prepare(
            'UPDATE clients
             SET
                nom = :nom,
                prenom = :prenom,
                telephone = :telephone,
                email = :email,
                ville = :ville,
                date_permis = :date_permis
             WHERE id = :id'
        );

        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':telephone' => $telephone,
            ':email' => $email,
            ':ville' => $ville,
            ':date_permis' => $date_permis !== '' ? $date_permis : null,
            ':id' => $id
        ]);

        redirect('index.php');

    } catch (Throwable $error) {
        error_log('Client update error: ' . $error->getMessage());
        http_response_code(500);
        exit('An internal error occurred. Please try again later.');
    }
}
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Kraya - Edit Client</title>
</head>

<body>

    <h1>Edit Client</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <h2>Please correct the following errors:</h2>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= e($id) ?>">

        <label for="nom">Last name:</label>
        <input
            type="text"
            id="nom"
            name="nom"
            value="<?= e($client['nom']) ?>"
            required
        >

        <br><br>

        <label for="prenom">First name:</label>
        <input
            type="text"
            id="prenom"
            name="prenom"
            value="<?= e($client['prenom']) ?>"
            required
        >

        <br><br>

        <label for="telephone">Telephone:</label>
        <input
            type="text"
            id="telephone"
            name="telephone"
            value="<?= e($client['telephone']) ?>"
            required
        >

        <br><br>

        <label for="email">Email:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= e($client['email']) ?>"
            required
        >

        <br><br>

        <label for="ville">City:</label>
        <input
            type="text"
            id="ville"
            name="ville"
            value="<?= e($client['ville']) ?>"
            required
        >

        <br><br>

        <label for="date_permis">Driving license date:</label>
        <input
            type="date"
            id="date_permis"
            name="date_permis"
            value="<?= e($client['date_permis'] ?? '') ?>"
        >

        <br><br>

        <button type="submit">Save changes</button>

        <a href="index.php">Cancel</a>

    </form>

</body>
</html>
