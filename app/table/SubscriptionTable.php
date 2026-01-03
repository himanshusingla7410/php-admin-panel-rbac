<?php

require (__DIR__.'/ITable.php');

class SubscriptionTable implements ITable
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
        $this->table['title']="";
        return $this;
    }

    public function theads()
    {
        $this->table['theads']=['ID', 'Type of subscription', 'Subscription/strategy Name', 'Subscribed Date', 'Start-End', 'Invoice', 'Status', 'Refund'];
        return $this;
    }

    public function columns()
    {
        $this->table['columns']=['id','type','name','date','end_date','invoice','status','coupon'];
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
