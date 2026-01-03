<?php

require(__DIR__ . '/ITable.php');

class DeploymentsTable implements ITable
{
    protected $table = [];

    public function __construct(protected $data)
    {
        $this->title();
        $this->theads();
        $this->columns();
        $this->data();
    }

    public function title()
    {
        $this->table['title'] = '';
        return $this;
    }

    public function theads()
    {
        $this->table['theads'] = ['Strategy ID', 'Strategy Template', 'Broker', 'Deployment Date', 'Deployment Type', "Exchanges", 'Status', 'Postions', 'Orders'];
        return $this;
    }

    public function columns()
    {
        $this->table['columns'] = ['id', 'strategy_template', 'broker', 'deployment_date', 'deployment_type', 'exchanges', 'status', 'positions', 'orders'];
        return $this;
    }

    public function data()
    {
        foreach ($this->data as &$item) {
            $item['strategy_template'] = "<a href=/strategyTemplate/" . $item['strategy_template_id'] . " class=hover:text-indigo-500  >" . $item['strategy_template'] . "</a>";
            if ($item['stock_bag'] === 'yes') {
                $item['strategy_template'] .= '<sup class="bg-indigo-400 font-semibold px-0.5 rounded-md text-white text-xs">stock bag</sup>';
            }
        }

        $this->table['data'] = $this->data;

        return $this;
    }

    public function get()
    {
        return $this->table;
    }
}
