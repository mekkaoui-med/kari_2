<?php
require_once __DIR__ . '/../config/db.php';
$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT,
    [
        'options'=> [
            'min_range'=> 1
        ]
    ]
);
if($id === false){
    http_response_code(400);
    exit('Invalide client ID');
}
try{
    $stm = db()->prepare(
        'SELECT COUNT(*)
        FROM reservations
        WHERE id_client = :id'
    );
    $stm->execute([
        ':id'=> $id
    ]);
    $reservation = $stm->fetchColumn();
    if($reservation > 0 ){
        exit('cnanot delet this client because reservations exist');
    }
    $stm = db()->prepare(
        'DELETE FROM clients WHERE id = :id'
    );
    $stm->execute([
        ':id' =>$id
    ]);
    redirect('index.php');
}catch(Throwable $error){
    error_log('client deletion check error :' . $error->getMessage());
    http_response_code(500);
    exit('An internal error occurred. Please try again later');
}
