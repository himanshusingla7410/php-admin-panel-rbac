<?php

require (__DIR__.'/ITable.php');

class StrategyTemplateDetailsTable implements ITable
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
        $this->table['title']='List of strategies using this template:';
        return $this;
    }

    public function theads()
    {
        $this->table['theads']=['Strategy ID', 'User Name', 'Deployment Date', 'Deployment Type', 'Status'];
        return $this;
    }

    public function columns()
    {
        $this->table['columns']=['id', 'subscriber_name', 'deployment_date', 'deployment_type', 'status'];
        return $this;
    }

    public function data()
    {
        foreach($this->data as &$item){
            $item['subscriber_name'] = "<a href=/user/". $item['subscriber_id']. " class=text-indigo-500 underline  >". $item['subscriber_name'] ."</a>";
            $item['id'] = "<a href=/strategy/". $item['id']. " class=text-indigo-500 underline  >". $item['id'] ."</a>";

        }
        $this->table['data']=$this->data;

        return $this;
    }

    public function get()
    {
        return $this->table;
    }
}
