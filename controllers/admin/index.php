<?php
require(__DIR__ . '/../../app/Service/TableService.php');
require(__DIR__ . '/../../app/table/ModeratorTable.php');
require(__DIR__ . '/../../app/table/AdminAddUserTable.php');

$builder = new QueryBuilder('users', 'u');



$moderators = $builder->select('permissions', 'p', 'u.name,u.mobile_number,u.id')
    ->leftJoin('users', 'u', 'p.user_id', '=', 'u.id')
    ->where('p.id', '=', Auth::id())
    ->andWhere('p.moderator', '=', 1)
    ->getAll();

$addedUsers = $builder->select('permissions', 'p', 'u.name,u.mobile_number,u.id,u.role,u.email,p.create_p,p.read_p,p.update_p,p.delete_p')
    ->leftJoin('users', 'u', 'p.user_id', '=', 'u.id')
    ->where('p.id', '=', Auth::id())
    ->getAll();

$users = $builder->select('users', 'u', 'name,id')
    ->orderBy('id','Asc')
    ->limit(20)
    ->getAll();

  
$options = [];
foreach ($users as $user) {
    $options[$user['id']] = $user['name'];
}


$service = new TableService(new ModeratorTable($moderators));
$tables = $service->get();
$service2 = new TableService(new AdminAddUserTable($addedUsers));
$table2 = $service2->get();

view('/admin/index.view.php', ['tables' => $tables, 'table2' => $table2, 'users' => $options]);
