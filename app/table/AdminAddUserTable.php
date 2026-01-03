<?php


class AdminAddUserTable implements ITable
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
        $this->table['theads'] = ['ID', 'Name', 'Email', 'Mobile', 'Role', 'Create', 'Read', 'Update', 'Delete', '_', '_'];
        return $this;
    }

    public function columns()
    {
        $this->table['columns'] = ['id', 'name', 'email', 'mobile_number', 'role', 'create_p', 'read_p', 'update_p', 'delete_p', 'edit', 'delete'];
        return $this;
    }

    public function data()
    {
        foreach ($this->data as &$item) {
            $item['edit'] = $this->addEditBtn($item['id']);
            $item['delete'] = $this->addDeleteBtn($item['id']);
            $item['create_p'] = $item['create_p'] === 'on' ? $this->addTickMark() : $this->addCrossMark();
            $item['read_p'] = $item['read_p'] === 'on' ? $this->addTickMark() : $this->addCrossMark();
            $item['update_p'] = $item['update_p'] === 'on' ? $this->addTickMark() : $this->addCrossMark();
            $item['delete_p'] = $item['delete_p'] === 'on' ? $this->addTickMark() : $this->addCrossMark();
        }
        $this->table['data'] = $this->data;

        return $this;
    }

    protected function addDeleteBtn($id)
    {
        return '<form action="/admin-dashboard/delete" method="POST">
            <input type="hidden" name="_method" value="DELETE">
            <input type="hidden" name="table" value="">
            <input type="hidden" name="__delete" id="__delete" value=' . $id . '>
            <button type="submit" id="__delete-btn"><i class="fa-solid fa-trash"></i></button>
        </form>';
    }

    protected function addEditBtn($id)
    {
        return ' <td id="__edit-btn">                        
            <input type="hidden" name="__edit" id="__edit" value=' . $id . '>
            <span><i class="fa-solid fa-pen-to-square"></i></span>
        </td>';
    }

    protected function addTickMark()
    {
        return '<div class=" flex justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="#22c55e" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>';
    }

    protected function addCrossMark()
    {
        return '<div class=" flex justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="#ef4444" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>';
    }

    public function get()
    {
        return $this->table;
    }
}
