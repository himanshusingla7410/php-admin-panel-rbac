<?php

require(__DIR__.'/ITable.php');

class BacktestTable implements ITable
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
        $this->table['title'] = "Backtests";
        return $this;
    }

    public function theads()
    {
        $this->table['theads'] = ['ID', 'Deployed Time', 'Start Time', 'Template', 'Report Status', 'Progress', 'S Credit', 'W Credit', " ", " "];
        return $this;
    }

    public function columns()
    {
        $this->table['columns'] = ['id', 'created_at', 'created_at', 'template', 'report_status', 'progress', 's_credit', 'w_credit','addition'];
        return $this;
    }
    
    public function data()
    {

        foreach($this->data as &$item) {
            $item['addition'] = $this->add();
        }

        $this->table['data'] = $this->data;
        return $this;
    }

    protected function add()
    {
        return ' <td><span class="bg-indigo-500 rounded-md text-white font-semibold px-1">Can Credit</span></td>
                <td><Button type="button" class="border border-indigo-500 rounded-md m-2 text-indigo-500 hover:bg-indigo-500 hover:text-white p-2">Fix 404</Button></td>';
    }
        

    public function get()
    {
        return $this->table;
    }
}