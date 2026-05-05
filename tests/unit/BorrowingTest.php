<?php

namespace App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\BookModel;
use App\Models\MemberModel;
use App\Models\BorrowingModel;

class BorrowingTest extends CIUnitTestCase
{
    use FeatureTestTrait, DatabaseTestTrait;

    protected $refresh = true;
    protected $namespace = 'App';

    protected $bookId;
    protected $memberId;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Buat data kategori (diperlukan untuk foreign key book)
        $categoryModel = new \App\Models\CategoryModel();
        $catId = $categoryModel->insert([
            'name' => 'Programming',
            'description' => 'Books about programming'
        ]);

        // 2. Buat data buku
        $bookModel = new BookModel();
        $this->bookId = $bookModel->insert([
            'category_id' => $catId,
            'title'       => 'PHPUnit Testing Guide',
            'author'      => 'Test Author',
            'publisher'   => 'Gramedia',
            'year'        => 2024,
            'isbn'        => '1234567890',
            'stock'       => 5
        ]);

        // 3. Buat data member
        $memberModel = new MemberModel();
        $this->memberId = $memberModel->insert([
            'member_code' => 'M001',
            'name'        => 'John Doe',
            'email'       => 'john@example.com',
            'phone'       => '08123456789',
            'address'     => 'Jl. Testing No. 123',
            'status'      => 'active'
        ]);
    }

    /**
     * Test proses peminjaman buku (valid)
     */
    public function testStoreBorrowingValid()
    {
        // Data input form peminjaman
        $data = [
            'book_id'     => $this->bookId,
            'member_id'   => $this->memberId,
            'borrow_date' => date('Y-m-d'),
            'due_date'    => date('Y-m-d', strtotime('+7 days'))
        ];

        // Jalankan request POST ke /borrowings/store dengan session login
        $result = $this->withSession(['logged_in' => true])
                       ->post('borrowings/store', $data);

        // Memastikan redirect ke daftar peminjaman
        $result->assertRedirectTo('/borrowings');

        // Memastikan data tersimpan di database
        $this->seeInDatabase('borrowings', [
            'book_id'   => $this->bookId,
            'member_id' => $this->memberId,
            'status'    => 'borrowed'
        ]);

        // Memastikan stok buku berkurang (5 - 1 = 4)
        $bookModel = new BookModel();
        $book = $bookModel->find($this->bookId);
        $this->assertEquals(4, $book['stock']);
    }

    /**
     * Test peminjaman gagal jika stok habis
     */
    public function testStoreBorrowingOutOfStock()
    {
        // Ubah stok jadi 0
        $bookModel = new BookModel();
        $bookModel->update($this->bookId, ['stock' => 0]);

        $data = [
            'book_id'     => $this->bookId,
            'member_id'   => $this->memberId,
            'borrow_date' => date('Y-m-d'),
            'due_date'    => date('Y-m-d', strtotime('+7 days'))
        ];

        $result = $this->withSession(['logged_in' => true])
                       ->post('borrowings/store', $data);

        // Memastikan ada flashdata error
        $result->assertSessionHas('error', 'Stok buku habis.');
    }
}
