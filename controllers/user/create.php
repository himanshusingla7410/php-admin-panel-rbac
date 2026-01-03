<?php

$builder = new QueryBuilder('users', 'u');


try {
    if (Validate::string([$_POST['name'], $_POST['mobile_number'], $_POST['password']])) {

        $builder->raw('Insert into users (name,email,mobile_number,country,address,password,city,state,country_code)
        Values (:name,:email,:mobile_number,:country,:address,:password,:city,:state,:country_code)', [
            ':name' => trim($_POST['name']),
            ':email' => $_POST['email'],
            ':mobile_number' => trim($_POST['mobile_number']),
            ':country' => trim($_POST['country']),
            ':address' => trim($_POST['address']),
            ':password' => trim($_POST['password']),
            ':city' => trim($_POST['city']),
            ':state' => trim($_POST['state']),
            ':country_code' => trim($_POST['country_code']),
        ]);

        Session::flash('success', 'User added successfully.');
        redirect('/user/create');
    }
    Session::flash('failed', 'Please add valid form fields and resubmit form.');
} catch (Exception $e) {
    Session::flash('failed', 'Failed to add user.');
}




redirect('/user/create');
