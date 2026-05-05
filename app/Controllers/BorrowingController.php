<?php

namespace App\Controllers;

use App\Models\BorrowingModel;
use App\Models\BookModel;
use App\Models\MemberModel;

class BorrowingController extends BaseController
{
    protected $borrowingModel;
    protected $bookModel;
    protected $memberModel;

    public function __construct()
    {
        $this->borrowingModel = new BorrowingModel();
        $this->bookModel = new BookModel();
        $this->memberModel = new MemberModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Peminjaman',
            'borrowings' => $this->borrowingModel->getBorrowingsDetailed()
        ];
        return view('borrowings/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Peminjaman Baru',
            'books' => $this->bookModel->where('stock >', 0)->findAll(),
            'members' => $this->memberModel->where('status', 'active')->findAll()
        ];
        return view('borrowings/create', $data);
    }

    public function store()
    {
        $book_id = $this->request->getVar('book_id');
        $book = $this->bookModel->find($book_id);

        if ($book['stock'] <= 0) {
            session()->setFlashdata('error', 'Stok buku habis.');
            return redirect()->back();
        }

        $borrow_date = $this->request->getVar('borrow_date');
        $due_date = $this->request->getVar('due_date');

        if ($due_date < $borrow_date) {
            session()->setFlashdata('error', 'Tanggal pengembalian tidak boleh kurang dari tanggal pinjam.');
            return redirect()->back();
        }

        $this->borrowingModel->save([
            'book_id' => $book_id,
            'member_id' => $this->request->getVar('member_id'),
            'borrow_date' => $borrow_date,
            'due_date' => $due_date,
            'status' => 'borrowed'
        ]);

        // Reduce stock
        $this->bookModel->update($book_id, ['stock' => $book['stock'] - 1]);

        session()->setFlashdata('success', 'Peminjaman berhasil dicatat.');
        return redirect()->to('/borrowings');
    }

    public function show($id)
    {
        $borrowing = $this->borrowingModel->select('borrowings.*, books.title as book_title, members.name as member_name, members.member_code')
                                         ->join('books', 'books.id = borrowings.book_id')
                                         ->join('members', 'members.id = borrowings.member_id')
                                         ->find($id);
        
        if (!$borrowing) {
            return redirect()->to('/borrowings');
        }

        $data = [
            'title' => 'Detail Peminjaman',
            'borrowing' => $borrowing
        ];
        return view('borrowings/show', $data);
    }

    public function edit($id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if (!$borrowing) {
            return redirect()->to('/borrowings');
        }

        $data = [
            'title' => 'Edit Peminjaman',
            'borrowing' => $borrowing,
            'books' => $this->bookModel->findAll(), // Allow all books for editing
            'members' => $this->memberModel->findAll()
        ];
        return view('borrowings/edit', $data);
    }

    public function update($id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if (!$borrowing) {
            return redirect()->to('/borrowings');
        }

        $borrow_date = $this->request->getVar('borrow_date');
        $due_date = $this->request->getVar('due_date');

        if ($due_date < $borrow_date) {
            session()->setFlashdata('error', 'Tanggal pengembalian tidak boleh kurang dari tanggal pinjam.');
            return redirect()->back();
        }

        $this->borrowingModel->update($id, [
            'book_id' => $this->request->getVar('book_id'),
            'member_id' => $this->request->getVar('member_id'),
            'borrow_date' => $borrow_date,
            'due_date' => $due_date,
            'status' => $this->request->getVar('status'),
            'return_date' => $this->request->getVar('return_date') ?: null,
            'fine' => $this->request->getVar('fine') ?: 0
        ]);

        session()->setFlashdata('success', 'Data peminjaman berhasil diperbarui.');
        return redirect()->to('/borrowings');
    }

    public function delete($id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if ($borrowing && $borrowing['status'] == 'borrowed') {
            // Restore stock if it was still borrowed
            $book = $this->bookModel->find($borrowing['book_id']);
            $this->bookModel->update($borrowing['book_id'], ['stock' => $book['stock'] + 1]);
        }

        $this->borrowingModel->delete($id);
        session()->setFlashdata('success', 'Data peminjaman berhasil dihapus.');
        return redirect()->to('/borrowings');
    }

    public function return_book($id)
    {
        $borrowing = $this->borrowingModel->find($id);
        if (!$borrowing || $borrowing['status'] != 'borrowed') {
            return redirect()->to('/borrowings');
        }

        $today = date('Y-m-d');
        $due_date = $borrowing['due_date'];
        $fine = 0;

        if ($today > $due_date) {
            $diff = strtotime($today) - strtotime($due_date);
            $days = floor($diff / (60 * 60 * 24));
            $fine = $days * 10000;
        }

        $this->borrowingModel->update($id, [
            'return_date' => $today,
            'fine' => $fine,
            'status' => 'returned'
        ]);

        // Increase stock
        $book = $this->bookModel->find($borrowing['book_id']);
        $this->bookModel->update($borrowing['book_id'], ['stock' => $book['stock'] + 1]);

        session()->setFlashdata('success', 'Buku berhasil dikembalikan. Denda: Rp ' . number_format($fine, 0, ',', '.'));
        return redirect()->to('/borrowings');
    }
}
