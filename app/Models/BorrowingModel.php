<?php

namespace App\Models;

use CodeIgniter\Model;

class BorrowingModel extends Model
{
    protected $table            = 'borrowings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['book_id', 'member_id', 'borrow_date', 'due_date', 'return_date', 'fine', 'status'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getBorrowingsDetailed()
    {
        return $this->select('borrowings.*, books.title as book_title, members.name as member_name, members.member_code')
                    ->join('books', 'books.id = borrowings.book_id')
                    ->join('members', 'members.id = borrowings.member_id')
                    ->findAll();
    }
}
