<?php

$builder = new QueryBuilder('users', 'u');

try {

    $data = $builder->select('users', 'u',)
    ->where('id', '=', $_POST['_id'])
    ->get();
    
    if (!$data) {
        abort();
    }
    
    $builder->delete('users')
    ->where('id','=',$_POST['_id'])
    ->get();
    Session::flash('delete','User deleted successfully.');
} catch(Exception $e){
    throw new Exception('Failed to delete '. $e);
}


redirect('/dashboard');


