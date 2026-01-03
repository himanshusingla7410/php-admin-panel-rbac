<?php

$builder = new QueryBuilder('users', 'u');


try {
    if (Validate::email($_POST['email'])) {
        if (Validate::string([$_POST['name'], $_POST['password']])) {

            $builder->raw('Insert into users (name,email,password)
            Values (:name,:email,:password)', [
                ':name' => trim($_POST['name']),
                ':email' => $_POST['email'],
                ':password' => trim($_POST['password']),
            ]);
            redirect('/');
        }
        Session::flash('errors',[
            'name'=>'Please provide characters less than 20.',
            'password'=> 'Please provide characters less than 20.'
        ]);
        
        redirect('/user/registeration');
    }
    Session::flash('errors',['email'=>'Please provide valid email.']);
   
   
} catch (Exception $e) {
    Session::flash('failed', 'Oops! Something went wrong.');   
}


redirect('/user/registeration');


