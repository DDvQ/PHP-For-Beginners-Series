<?php

use Core\App;
use Core\Database;
use Core\Validator;

$db = App::resolve(Database::class);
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

if (! empty($errors)) {
    return view("movies/create.view.php", [
        'heading' => 'Create Movie',
        'errors' => $errors
    ]);
}

$db->query('INSERT INTO movies_list(user_id, title, review, poster) VALUES(:user_id, :title, :review, :poster)', [
    'user_id' => 1,
    'title' => $_POST['title'],
    'review' => $_POST['review'] ?: null,
    'poster' => $_POST['poster'] ?: null
]);

header('location: /movies');
die();
