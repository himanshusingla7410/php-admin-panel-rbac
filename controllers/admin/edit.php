<?php

$builder = new QueryBuilder('users', 'u');

try {
    
    foreach (['create_p', 'read_p', 'update_p', 'delete_p'] as $column) {
       $builder->update('permissions', $column , isset($_POST[$column]) ? $_POST[$column] : 0)
        ->where('user_id', '=', $_POST['_id'])
        ->get();
    }
    
    Session::flash('success', 'Permissions updated successfully.');
    redirect('/admin-dashboard');
} catch (Exception $e) {
    Session::flash('failed', 'Failed to update permissions');
    redirect('/admin-dashboard');
}
