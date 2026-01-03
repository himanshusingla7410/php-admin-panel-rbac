<?php


require(__DIR__ . '/ITable.php');

class ModeratorTable implements ITable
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
        $this->table['title'] = 'Moderators';
        return $this;
    }

    public function theads()
    {
        $this->table['theads'] = ['ID', 'Moderator', 'Contact No.', "_"];
        return $this;
    }

    public function columns()
    {
        $this->table['columns'] = ['id', 'name', 'mobile_number','delete'];
        return $this;
    }

    public function data()
    {
        foreach ($this->data as &$item) {
            $item['delete'] = $this->addDeleteBtn($item['id']);
        }
        $this->table['data'] = $this->data;

        return $this;
    }

    public function addDeleteBtn($id)
    {
        return'<form action="/admin-dashboard/delete" method="POST">
            <input type="hidden" name="_method" value="DELETE">
            <input type="hidden" name="table" value="Moderators">
            <input type="hidden" name="__delete" id="__delete" value=' .$id. '>
            <button type="submit" id="__delete-btn"><i class="fa-solid fa-trash"></i></button>
        </form>';
    }


    public function get()
    {
        return $this->table;
    }
}
