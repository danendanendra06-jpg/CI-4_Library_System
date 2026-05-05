<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run()
    {
        // 1. Admin User
        $users = [
            [
                'username' => 'admin',
                'email'    => 'admin@gmail.com',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role'     => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('users')->insertBatch($users);

        // 2. Categories
        $categories = [
            ['name' => 'Novel', 'description' => 'Buku fiksi naratif'],
            ['name' => 'Sains', 'description' => 'Buku ilmu pengetahuan alam'],
            ['name' => 'Sejarah', 'description' => 'Buku dokumentasi masa lalu'],
            ['name' => 'Teknologi', 'description' => 'Buku perkembangan teknologi informasi'],
        ];
        $this->db->table('categories')->insertBatch($categories);

        // 3. Members
        $members = [
            [
                'member_code' => 'MBR-001',
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'phone' => '08123456789',
                'address' => 'Jl. Merdeka No. 10, Jakarta',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'member_code' => 'MBR-002',
                'name' => 'Siti Aminah',
                'email' => 'siti@gmail.com',
                'phone' => '08987654321',
                'address' => 'Jl. Mawar No. 5, Bandung',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'member_code' => 'MBR-003',
                'name' => 'Andi Wijaya',
                'email' => 'andi@gmail.com',
                'phone' => '08556677889',
                'address' => 'Jl. Melati No. 2, Surabaya',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('members')->insertBatch($members);

        // 4. Books
        $books = [
            [
                'category_id' => 1,
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'isbn' => '9789793062791',
                'year' => 2005,
                'stock' => 10,
                'description' => 'Kisah perjuangan 10 anak di Belitung.',
                'image' => 'default.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 1,
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Hasta Mitra',
                'isbn' => '9789799731234',
                'year' => 1980,
                'stock' => 5,
                'description' => 'Kisah Minke di zaman kolonial.',
                'image' => 'default.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 2,
                'title' => 'Cosmos',
                'author' => 'Carl Sagan',
                'publisher' => 'Random House',
                'isbn' => '9780375508325',
                'year' => 1980,
                'stock' => 7,
                'description' => 'Explorasi alam semesta dan peradaban.',
                'image' => 'default.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'category_id' => 4,
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'publisher' => 'Prentice Hall',
                'isbn' => '9780132350884',
                'year' => 2008,
                'stock' => 12,
                'description' => 'Panduan menulis kode yang bersih.',
                'image' => 'default.jpg',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('books')->insertBatch($books);

        // 5. Borrowings
        $borrowings = [
            [
                'book_id' => 1,
                'member_id' => 1,
                'borrow_date' => date('Y-m-d', strtotime('-10 days')),
                'due_date' => date('Y-m-d', strtotime('-3 days')),
                'return_date' => date('Y-m-d', strtotime('-1 days')),
                'fine' => 20000.00,
                'status' => 'returned',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'book_id' => 2,
                'member_id' => 2,
                'borrow_date' => date('Y-m-d', strtotime('-5 days')),
                'due_date' => date('Y-m-d', strtotime('+2 days')),
                'return_date' => null,
                'fine' => 0.00,
                'status' => 'borrowed',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('borrowings')->insertBatch($borrowings);

        // 6. Payments
        $payments = [
            [
                'borrowing_id' => 1,
                'payment_date' => date('Y-m-d'),
                'payment_type' => 'denda',
                'amount' => 20000.00,
                'payment_method' => 'cash',
                'description' => 'Bayar denda telat 2 hari',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'borrowing_id' => null,
                'payment_date' => date('Y-m-d'),
                'payment_type' => 'sewa',
                'amount' => 5000.00,
                'payment_method' => 'QRIS',
                'description' => 'Sewa harian buku umum',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('payments')->insertBatch($payments);
    }
}
