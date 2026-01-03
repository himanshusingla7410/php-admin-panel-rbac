<?php

$builder = new QueryBuilder('users', 'u');


try {
    if (Validate::email($_POST['email'])) {

        $data = $builder->select('users', 'u', 'id')
            ->where('email', '=', $_POST['email'])
            ->get();
        
        if (!$data) {
            Session::flash('failed', 'No user found!');
            redirect('/admin-dashboard');
        }
        
        $user = $builder->select('permissions','p','id')
                        ->where('user_id','=',$data['id'])
                        ->andWhere('id','=',Auth::id())
                        ->get();
        
        if($user) {
             Session::flash('failed', 'It seems user already added.');
            redirect('/admin-dashboard');
        }


        $builder->raw('Insert into permissions (id,user_id)
        Values (:id,:user_id)', [
            ':id' => Auth::id(),
            ':user_id' => $data['id'],
        ]);

        Session::flash('success', 'User added successfully.');
        redirect('/admin-dashboard');
    }
    Session::flash('failed', 'Please provide valid email.');
    redirect('/admin-dashboard');

} catch (Exception $e) {
    throw new Exception('Failed to add user'.$e);
    
}
