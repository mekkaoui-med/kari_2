<?php 
require_once __DIR__ . '/../config/db.php';
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT,
    [
        'options' =>[
            'min_range' => 1
        ]
    ]
);
if($id === false){
    http_response_code(400);
    exit('Invalid Vehicle ID.');
}

try{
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
         WHERE id = :id'
    );
    $stm->execute(
        [':id'=>$id]
    );
    $vehicule = $stm->fetch(PDO::FETCH_ASSOC);
    if(!$vehicule){
        http_response_code(404);
        exit('Vehicle not found');
    }
}catch(Throwable $error){
    error_log('vehicule retrieval error:' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later.');
}
$errors = [];

$immatriculation = $vehicule['immatriculation'];
$marque = $vehicule['marque'];
$modele = $vehicule['modele'];
$annee = $vehicule['annee'];
$carburant = $vehicule['carburant'] ?? '';
$couleur = $vehicule['couleur'] ?? '';
$prix_jour_centimes = $vehicule['prix_jour_centimes'];
$kilometrage = $vehicule['kilometrage'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $immatriculation = strtoupper(trim($_POST['immatriculation'] ?? ''));
    $marque = trim($_POST['marque'] ?? '');
    $modele = trim($_POST['modele'] ?? '');
    $annee = trim($_POST['annee'] ?? '');
    $carburant = trim($_POST['carburant'] ?? '');
    $couleur = trim($_POST['couleur'] ?? '');
    $prix_jour_centimes = trim($_POST['prix_jour_centimes'] ?? '');
    $kilometrage = trim($_POST['kilometrage'] ?? '');


    
if (!preg_match('/^[0-9]{1,5}-[A-Z]-[0-9]{1,2}$/', $immatriculation)) {
    $errors[] = 'Invalid registration format. Example: 12345-A-6.';
}


if ($marque === '' || mb_strlen($marque, 'UTF-8') > 50) {
    $errors[] = 'Brand is required and must not exceed 50 characters.';
}


if ($modele === '' || mb_strlen($modele, 'UTF-8') > 50) {
    $errors[] = 'Model is required and must not exceed 50 characters.';
}
$yearValue = filter_var(
    $annee,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1900, 'max_range' => 2100]]
);

if ($yearValue === false) {
    $errors[] = 'Year must be an integer between 1900 and 2100.';
}

if (mb_strlen($carburant, 'UTF-8') > 50) {
    $errors[] = 'Fuel must not exceed 50 characters.';
}

if (mb_strlen($couleur, 'UTF-8') > 20) {
    $errors[] = 'Color must not exceed 20 characters.';
}

$priceValue = filter_var(
    $prix_jour_centimes,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 20000, 'max_range' => 80000]]
);

if ($priceValue === false) {
    $errors[] = 'Daily price must be an integer between 20000 and 80000 centimes.';
}

$mileageValue = null;

if ($kilometrage !== '') {
    $mileageValue = filter_var(
        $kilometrage,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    );

    if ($mileageValue === false) {
        $errors[] = 'Mileage must be a non-negative integer.';
    }
}
if (empty($errors)) {
    try {
        $stm = db()->prepare(
            'UPDATE vehicules
             SET
                immatriculation = :immatriculation,
                marque = :marque,
                modele = :modele,
                annee = :annee,
                carburant = :carburant,
                couleur = :couleur,
                prix_jour_centimes = :prix_jour_centimes,
                kilometrage = :kilometrage
             WHERE id = :id'
        );

        $stm->execute([
            ':immatriculation' => $immatriculation,
            ':marque' => $marque,
            ':modele' => $modele,
            ':annee' => $yearValue,
            ':carburant' => $carburant !== '' ? $carburant : null,
            ':couleur' => $couleur !== '' ? $couleur : null,
            ':prix_jour_centimes' => $priceValue,
            ':kilometrage' => $mileageValue,
            ':id' => $id
        ]);

        redirect('index.php');

    } catch (PDOException $error) {
        if ($error->getCode() === '23505') {
            $errors[] = 'This registration number already exists.';
        } else {
            error_log('Vehicle update error: ' . $error->getMessage());
            http_response_code(500);
            exit('An internal error occurred. Please try again later.');
        }
    } catch (Throwable $error) {
        error_log('Vehicle update error: ' . $error->getMessage());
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
    <title>Edit Vehicle</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <h1>Edit Vehicle</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= e($id) ?>">

        <label>Registration</label>
        <input type="text" name="immatriculation"
               value="<?= e($immatriculation) ?>" required>

        <label>Brand</label>
        <input type="text" name="marque"
               value="<?= e($marque) ?>" required>

        <label>Model</label>
        <input type="text" name="modele"
               value="<?= e($modele) ?>" required>

        <label>Year</label>
        <input type="number" name="annee"
               value="<?= e($annee) ?>" required>

        <label>Fuel</label>
        <input type="text" name="carburant"
               value="<?= e($carburant) ?>">

        <label>Color</label>
        <input type="text" name="couleur"
               value="<?= e($couleur) ?>">

        <label>Daily price (centimes)</label>
        <input type="number" name="prix_jour_centimes"
               value="<?= e($prix_jour_centimes) ?>" required>

        <label>Mileage</label>
        <input type="number" name="kilometrage"
               value="<?= e($kilometrage) ?>">

        <button type="submit">Save changes</button>
        <a href="index.php">Cancel</a>

    </form>

</body>
</html>
