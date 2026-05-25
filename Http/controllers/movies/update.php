<?php

use Core\App;
use Core\Database;
use Core\Validator;

$db = App::resolve(Database::class);

$currentUserId = 1;

$movie = $db->query('select * from movies_list where id = :id', [
    'id' => $_POST['id']
])->findOrFail();

authorize($movie['user_id'] === $currentUserId);

$errors = [];

if (! Validator::string($_POST['title'], 1, 255)) {
    $errors['title'] = 'A title of no more than 255 characters is required.';
}

if (! empty($_POST['review']) && ! Validator::string($_POST['review'], 1, 1000)) {
    $errors['review'] = 'A review of no more than 1,000 characters is allowed.';
}

if (! empty($_POST['poster']) && ! Validator::string($_POST['poster'], 1, 255)) {
    $errors['poster'] = 'A poster of no more than 255 characters is allowed.';
}

if (count($errors)) {
    return view('movies/edit.view.php', [
        'heading' => 'Edit Movie',
        'errors' => $errors,
        'movie' => $movie
    ]);
}

$db->query('update movies_list set title = :title, review = :review, poster = :poster where id = :id', [
    'id' => $_POST['id'],
    'title' => $_POST['title'],
    'review' => $_POST['review'] ?: null,
    'poster' => $_POST['poster'] ?: null
]);

header('location: /movies');
die();
