<?php 
require_once __DIR__ . '/../config/db.php';
try{
    $stm = db()->prepare(
        'SELECT id, nom, prenom, telephone, email, ville, date_permis 
        FROM clients 
        ORDER BY id DESC'
    );
    $stm->execute();
    $clients = $stm->fetchALL(PDO::FETCH_ASSOC);
   
}catch (Throwable $error){
    error_log('clients listing error:' . $error->getMessage());
    http_response_code(500);
    exit('an internal errror occurred . pleas try again later.');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Clients</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

    <h1>Clients</h1>
    <a href="create.php" class="btn">+ Add Client</a>
    <a href="../vehicules/index.php" class="btn">+ Add vihicule</a>
    <div class="table-wrap">
    <table >
        <thead>
            <tr>
                <th>ID</th>
                <th>Last name</th>
                <th>First name</th>
                <th>Telephone</th>
                <th>Email</th>
                <th>City</th>
                <th>Driving license date</th>
                <th>Actions</th>

            </tr>
        </thead>

        <tbody>
            <?php foreach($clients as $client): ?>
                <tr>
                    <td><?= e($client['id']) ?></td>
                    <td><?= e($client['nom']) ?></td>
                    <td><?= e($client['prenom']) ?></td>
                    <td><?= e($client['telephone']) ?></td>
                    <td><?= e($client['email']) ?></td>
                    <td><?= e($client['ville']) ?></td>
                    <td><?= e($client['date_permis'] ?? '') ?></td>
                    <td>
                        <a href="edit.php?id=<?= e($client['id']) ?>">Edit</a>
                        <a href="delete.php?id=<?= e($client['id']) ?>">Delete</a>

                    </td>
                    
                    
                </tr>
            <?php endforeach ; ?>

        </tbody>
    </table>
    </div>

</body>
</html>