<?php

require (__DIR__.'/ITable.php');

class StrategyTemplateTable implements ITable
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
        $this->table['title']='';
        return $this;
    }

    public function theads()
    {
        $this->table['theads']=['ID', 'Name', 'Is Public', 'Run Every', 'Run Frequency', 'API Controlled', 'Status', 'On Marketplace', "Exchanges"];
        return $this;
    }

    public function columns()
    {
        $this->table['columns']=['id','name','is_public','run_every','run_frequency','api_controlled','status','on_marketplace','exchanges'];
        return $this;
    }

    public function data()
    {
        foreach($this->data as &$item){
            $item['name'] = "<a href=/strategyTemplate/". $item['id']. " class=hover:text-indigo-500  >". $item['name'] ."</a>";

        }
        $this->table['data']=$this->data;

        return $this;
    }

    public function get()
    {
        return $this->table;
    }
}
