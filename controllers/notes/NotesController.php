<?php


require(__DIR__.'/../../core/Database.php');
$config = require(__DIR__.'/../../core/config.php');

$db = new Database($config['database']);

$db->query('
    INSERT INTO notes(note, user_id) values ( :note,:user_id )
',[
    'note' => $_GET['notes'],
    'user_id' => $_GET['user_id']
]);

$data= $db->query('select note from notes where user_id = :user_id',['user_id'=> $_GET['user_id']])->getAll();

view('/notes/show.view.php',['data' => $data]);

