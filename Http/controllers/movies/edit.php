<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$currentUserId = 1;

$movie = $db->query('select * from movies_list where id = :id', [
    'id' => $_GET['id']
])->findOrFail();

authorize($movie['user_id'] === $currentUserId);

view("movies/edit.view.php", [
    'heading' => 'Edit Movie',
    'errors' => [],
    'movie' => $movie
]);
