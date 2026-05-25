<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$currentUserId = 1;

$movie = $db->query('select * from movies_list where id = :id', [
    'id' => $_POST['id']
])->findOrFail();

authorize($movie['user_id'] === $currentUserId);

$db->query('delete from movies_list where id = :id', [
    'id' => $_POST['id']
]);

header('location: /movies');
exit();
