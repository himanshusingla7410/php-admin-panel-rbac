<?php

$builder = new QueryBuilder('users', 'u');

try {

        $data = $builder->select('users', 'u',)
                ->where('id', '=', $_POST['_id'])
                ->get();

        if (!$data) {
                abort();
        }
        $builder->update('users', 'role', $_POST['role'])
                ->where('id', '=', $_POST['_id'])
                ->get();
        
        

} catch (Exception $e) {
        throw new Exception('No user found');
}


echo json_encode($data);
exit();
