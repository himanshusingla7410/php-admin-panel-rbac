<?php

require(__DIR__.'/../core/Database.php');

class QueryBuilder extends Database
{
    protected $baseTable;
    protected $baseAliase;
    protected $query;
    protected $params = [];


    public function __construct($baseTable, $baseAliase)
    {
        $config = require __DIR__ . '/config.php';
        Parent::__construct($config['database']);
        $this->baseTable = (string) $baseTable;
        $this->baseAliase = (string) $baseAliase ?: "";
    }

    public function select($table, $aliase = "", $columns = '*')
    {
        $this->params = [];
        $this->query = 'select ' . $columns . ' from ' . $table . " " . $aliase;

        return $this;
    }

    public function leftJoin($table, $aliase, $column, $operator, $secondColumn)
    {

        $aliase = $aliase ?: "";
        $this->query .= ' LEFT JOIN ' . $table . " as " . $aliase .
            ' ON ' . $column . $operator  . $secondColumn;

        return $this;
    }

    public function where($condition, $operator, $value)
    {
        $this->parameterizedQuery($condition, $value);
        $this->query .= ' where ' . $condition . $operator . ':' . str_replace('.', '_', $condition);

        return $this;
    }

    public function andWhere($condition, $operator, $value)
    {
        $this->parameterizedQuery($condition, $value);
        $this->query .= ' AND ' . $condition . $operator . ':' . str_replace('.', '_', $condition);

        return $this;
    }

    public function limit($num) 
    {
        $this->query .= ' LIMIT ' . $num;

        return $this;
    }

    public function raw($string,$parameters=[])
    {
         Parent::query($string,$parameters);
    }

    protected function parameterizedQuery($key, $value)
    {
        $key = str_replace('.', '_', $key);
        $this->params = array_merge($this->params, [$key => $value]);
        return $this;
    }

   public function update($tableToUpdate,$columnToUpdate,$value)
   {
        $this->query = "";
        $this->params = [];
        $this->query .= "UPDATE {$tableToUpdate} SET {$columnToUpdate} =  '{$value}' ";

        return $this;
   }

   public function delete($tableName)
   {    
        $this->query = "";
        $this->params = [];
        $this->query .= "DELETE FROM {$tableName} ";
        return $this;

   }
  
   public function orderBy(string $column, string $orderType)
   {
    $this->query .= " ORDER BY {$column} {$orderType}";
    return $this; 
   }

    public function getQuery()
    {
        return $this->query;
    }

    public function getParameterisedValues(){
        return $this->params;
    }

    public function get()
    {
        $this->query($this->query, $this->params);
        $data = Parent::get();

        return $data;
    }

    public function getAll()
    {
        $this->query($this->query, $this->params);
        $data = Parent::getAll();

        return $data;
    }
}
