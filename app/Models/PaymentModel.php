<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['borrowing_id', 'payment_date', 'payment_type', 'amount', 'payment_method', 'description'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getPaymentsDetailed()
    {
        return $this->select('payments.*, books.title as book_title, members.name as member_name')
                    ->join('borrowings', 'borrowings.id = payments.borrowing_id', 'left')
                    ->join('books', 'books.id = borrowings.book_id', 'left')
                    ->join('members', 'members.id = borrowings.member_id', 'left')
                    ->findAll();
    }
}
