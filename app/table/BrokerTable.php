<?php

require (__DIR__.'/ITable.php');

class BrokerTable implements ITable
{
    protected $table=[];

    public function __construct(protected $data)
    {
        $this->title();
        $this->theads();
        $this->columns();
        $this->data();
    }

    public function title()
    {
        $this->table['title']='Broker Params:';
        return $this;
    }

    public function theads()
    {
        $this->table['theads']=['ID', 'Broker', 'Last Updated', 'Token'];
        return $this;
    }

    public function columns()
    {
        $this->table['columns']=['id','name','last_updated','token'];
        return $this;
    }

    public function data()
    {
        $this->table['data']=$this->data;
        return $this;
    }

    public function get()
    {
        return $this->table;
    }
}
