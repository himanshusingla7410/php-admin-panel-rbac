<?php

$builder = new QueryBuilder('users', 'u');


try {

    $data = $builder->select('permissions', 'p')
        ->where('user_id', '=', $_POST['__delete'])
        ->andWhere('id', '=', Auth::id())
        ->andWhere('moderator', '=', 1)
        ->get();

    if (!$data) {
        $builder->delete('permissions')
            ->where('user_id', '=', $_POST['__delete'])
            ->andWhere('id', '=', Auth::id())
            ->get();
    } else {

        if ($_POST['table'] !== 'Moderators') {
            $builder->delete('permissions')
                ->where('user_id', '=', $_POST['__delete'])
                ->andWhere('id', '=', Auth::id())
                ->get();

        } else {
            $builder->update('permissions', 'moderator', 0)
                ->where('user_id', '=', $_POST['__delete'])
                ->andWhere('id', '=', Auth::id())
                ->get();
        }
    }


    Session::flash('success', 'User deleted successfully.');
    redirect('/admin-dashboard');
} catch (Exception $e) {
    throw new Exception('Failed to delete ' . $e);
}
