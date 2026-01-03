<?php

$builder = new QueryBuilder('users', 'u');

try {

    if (Validate::string([$_POST['Role']], 4, 11)) {
        $data = $builder->select('users', 'u', 'id')
            ->where('id', '=', $_POST['Users'])
            ->get();

        if (!$data) {
            abort('/admin-dashboard', 404);
        }

        $builder->update('users', 'role', $_POST['Role'])
            ->where('id', '=', $_POST['Users'])
            ->get();

        Session::flash('success', 'User role updated successfully.');
        redirect('/admin-dashboard');
    }

    Session::flash('failed', 'Oops! Something went wrong.');
    redirect('/admin-dashboard');


} catch (Exception $e) {
    throw new Exception("Failed to update. {$e}");
}
