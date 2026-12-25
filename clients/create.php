<?php 
require_once __DIR__ . '/../config/db.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $date_permis = trim($_POST['date_permis'] ?? '');
    $source = trim($_POST['source'] ?? '');
    $remarque = trim($_POST['remarque'] ?? '');

    if(mb_strlen($nom) < 2 || mb_strlen($nom) > 40){
        $errors[] = "Last name must contain between 2 and 40 characters.";
        }
        if(mb_strlen($prenom, 'UTF-8') < 2 || mb_strlen($prenom, 'UTF-8') > 40){
            $errors[] = 'First name must contain between 2 and 40 characters.';
            }
            if(!preg_match('/^06[0-9]{8}$/', $telephone)){
                $errors[] = 'Telephone must contain exactly 10 digits and start with 06.';
                }
                if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
                    $errors[] = 'Please enter a valid email address.';
                    }
                    if(mb_strlen($ville, 'UTF-8') < 2 || mb_strlen($ville, 'UTF-8') > 20){
                        $errors[] = 'City must contain between 2 and 20 characters.';
                        }
                        if($date_permis !== ''){
                            $date = DateTime::createFromFormat('!Y-m-d',$date_permis);
                            if(!$date || $date->format('Y-m-d') !== $date_permis){
                                $errors[] = 'driving license date must be a valid date.';
                                }
                                }
                                if (mb_strlen($source, 'UTF-8') > 50) {
                                    $errors[] = 'Source cannot exceed 50 characters.';
                                    }
                                    
                                    if (mb_strlen($remarque, 'UTF-8') > 100) {
                                        $errors[] = 'Remarks cannot exceed 100 characters.';
                                        }
                                        
                                        
    if (empty($errors)) {
    try {
        $stmt = db()->prepare(
            'INSERT INTO clients
            (nom, prenom, telephone, email, ville, date_permis, source, remarque)
            VALUES
            (:nom, :prenom, :telephone, :email, :ville, :date_permis, :source, :remarque)'
        );

        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':telephone' => $telephone,
            ':email' => $email,
            ':ville' => $ville,
            ':date_permis' => $date_permis !== '' ? $date_permis : null,
            ':source' => $source !== '' ? $source : null,
            ':remarque' => $remarque !== '' ? $remarque : null,
        ]);

        redirect('index.php');

    } catch (Throwable $error) {
        error_log('Client creation error: ' . $error->getMessage());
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

    <title>Add a client - Kraya</title>
</head>
<body>

    <h1>Add a client</h1>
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
    

    <form method="POST" action="">

        <div>
            <label for="nom">Last name</label>
            <input type="text" id="nom" name="nom" value="<?= e($nom ?? '') ?>" required>
        </div>

        <div>
            <label for="prenom">First name</label>
            <input type="text" id="prenom" name="prenom" value = "<?=  e($prenom ?? '') ?>" required>
        </div>

        <div>
            <label for="telephone">Telephone</label>
            <input type="tel" id="telephone" name="telephone" value="<?= e($telephone ?? '') ?>" required>
        </div>

        <div>
            <label for="email">Email</label> 
            <input type="email" id="email" name="email" value= "<?=  e($email ?? '') ?>" required >
        </div>

        <div>
            <label for="ville">City</label>
            <input type="text" id="ville" name="ville" value="<?=  e($ville ?? '') ?>" required >
        </div>

        <div>
            <label for="date_permis">Driving license date</label>
            <input type="date" id="date_permis" name="date_permis" value="<?= e($date_permis ?? '') ?>">
        </div>

        <div>
            <label for="source">Source</label>
            <input type="text" id="source" name="source" value="<?=  e($source ?? '') ?>">
        </div>

        <div>
            <label for="remarque">Remarks</label>
            <textarea id="remarque" name="remarque"><?= e($remarque ?? '') ?></textarea>
        </div>

        <button type="submit">Add client</button>

    </form>

</body>
</html>