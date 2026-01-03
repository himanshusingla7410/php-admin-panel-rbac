<?php

class Database
{
    protected $connection;
    protected $statement;

    public function __construct($config)
    {
        $dsn = http_build_query($config, " ", ';');

        $this->connection = new PDO('mysql:' . $dsn, $username = 'root', $password = 'py2024', [
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        ]);
    }

    public function query($query, $params = [])
    {
        $this->statement = $this->connection->prepare($query);

        $this->statement->execute($params);

        return $this;
    }

    public  function get()
    {
        return $this->statement->fetch(PDO::FETCH_ASSOC);
        
    }

    public function getAll()
    {
        return $this->statement->fetchAll(PDO::FETCH_ASSOC);

    }
}


