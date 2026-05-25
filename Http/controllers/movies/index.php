<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$movies = $db->query('select * from movies_list where user_id = 1')->get();

view("movies/index.view.php", [
    'heading' => 'My Movies',
    'movies' => $movies
]);
