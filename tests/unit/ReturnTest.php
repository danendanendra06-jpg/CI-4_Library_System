<?php

namespace App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\BookModel;
use App\Models\MemberModel;
use App\Models\BorrowingModel;

class ReturnTest extends CIUnitTestCase
{
    use FeatureTestTrait, DatabaseTestTrait;

    protected $refresh = true;
    protected $namespace = 'App';

    /**
     * Test pengembalian buku dengan denda (telat 2 hari)
     */
    public function testReturnBookWithFine()
    {
        $bookModel = new BookModel();
        $memberModel = new MemberModel();
        $borrowingModel = new BorrowingModel();

        // 1. Siapkan data awal
        $categoryModel = new \App\Models\CategoryModel();
        $catId = $categoryModel->insert([
            'name' => 'Science',
            'description' => 'Science books'
        ]);

        $bookId = $bookModel->insert([
            'category_id' => $catId,
            'title'       => 'Calculus I',
            'author'      => 'Newton',
            'publisher'   => 'Academic Press',
            'year'        => 2020,
            'stock'       => 2
        ]);
        
        $memberId = $memberModel->insert([
            'member_code' => 'M002',
            'name'        => 'Jane Smith',
            'email'       => 'jane@example.com',
            'phone'       => '081222333444',
            'address'     => 'Avenue 5th',
            'status'      => 'active'
        ]);

        // 2. Buat data peminjaman yang SUDAH LEWAT JATUH TEMPO (misal 2 hari yang lalu)
        $dueDate = date('Y-m-d', strtotime('-2 days'));
        $borrowingId = $borrowingModel->insert([
            'book_id'     => $bookId,
            'member_id'   => $memberId,
            'borrow_date' => date('Y-m-d', strtotime('-9 days')),
            'due_date'    => $dueDate,
            'status'      => 'borrowed'
        ]);

        // 3. Panggil route pengembalian buku dengan session login
        $result = $this->withSession(['logged_in' => true])
                       ->get("borrowings/return/$borrowingId");

        // 4. Verifikasi denda
        // Denda = 2 hari * 10.000 = 20.000
        $this->seeInDatabase('borrowings', [
            'id'     => $borrowingId,
            'status' => 'returned',
            'fine'   => 20000
        ]);

        // 5. Verifikasi stok buku bertambah (2 + 1 = 3)
        $book = $bookModel->find($bookId);
        $this->assertEquals(3, $book['stock']);

        // 6. Cek flashdata sukses
        $result->assertSessionHas('success');
    }
}
