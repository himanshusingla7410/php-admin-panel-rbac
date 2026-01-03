<?php

$builder = new QueryBuilder('users', 'u');


if (Validate::email($_POST['email']) && Validate::password($_POST['password'])) {

    if (Auth::login($_POST['email'], $_POST['password'])) {

        redirect('/dashboard');
    }
    
    Session::flash('errors', [
        'email' => 'Please check your credentials.',
        'password' => 'Please check your credentials.'
    ]);

} else {

    Session::flash('errors', [
        'email' => 'Please enter valid credentials.',
        'password' => 'Please enter valid credentials.'
    ]);
}


redirect('/');
