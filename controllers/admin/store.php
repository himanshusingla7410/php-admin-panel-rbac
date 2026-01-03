<?php

$builder = new QueryBuilder('users', 'u');

$user = $builder->select('users', 'u', 'id')
    ->where('id', '=', $_POST['Moderator'])
    ->get();
if (!$user) {
    abort('/admin-dashboard', 404);
}

try {

    $data = $builder->select('permissions', 'p', 'user_id')
        ->where('user_id', '=', $_POST['Moderator'])
        ->andWhere('id', '=', Auth::id())
        ->get();

    if (!$data) {

        $getPermissions = $builder->select('permissions', 'p', 'create_p,read_p,update_p,delete_p')
            ->where('user_id', '=', $_POST['Moderator'])
            ->get();

        $builder->raw('Insert into permissions (id,user_id,create_p,read_p,update_p,delete_p,moderator) Value(:id,:user_id,:create_p,:read_p,:update_p,:delete_p,:moderator)', [
            ':id' => Auth::id(),
            ':user_id' => $_POST['Moderator'],
            ':create_p' => isset($getPermissions['create_p']) ? $getPermissions['create_p'] : 0,
            ':read_p' => isset($getPermissions['read_p']) ? $getPermissions['read_p'] : 0,
            ':update_p' => isset($getPermissions['update_p']) ? $getPermissions['update_p'] : 0,
            ':delete_p' => isset($getPermissions['delete_p']) ? $getPermissions['delete_p'] : 0,
            ':moderator' => 1
        ]);


        Session::flash('success', 'Moderator added succesfully.');
        redirect('/admin-dashboard');
    } else {
        $builder->update('permissions', 'moderator', 1)
            ->where('user_id', '=', $_POST['Moderator'])
            ->andWhere('id', '=', Auth::id())
            ->get();

        Session::flash('success', 'Moderator table refreshed.');
        redirect('/admin-dashboard');
    }
} catch (Exception $e) {
    throw new Exception('Failed to add moderator' . $e);
}
