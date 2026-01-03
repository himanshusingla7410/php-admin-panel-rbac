<?php

$builder = new QueryBuilder('users', 'u');

$data = $builder->select('users', 'u',)
    ->where('id', '=', $parts[2]?? '')
    ->get();

if (!$data) {
    abort();
}
$notes = $builder->select('notes', 'n', 'note')
    ->where('user_id', '=', $parts[2]?? '')
    ->getAll();
  

view('/user/show.view.php', ['data' => $data, 'notes' => $notes]);
