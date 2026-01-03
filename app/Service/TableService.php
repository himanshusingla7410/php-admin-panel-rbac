<?php


class TableService
{

    public function __construct(protected ITable $table)
    {}

    public function get()
    {
        $tables[]=$this->table->get();
        return $tables;
    }


}