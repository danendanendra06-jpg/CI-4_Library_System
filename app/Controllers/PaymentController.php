<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\BorrowingModel;

class PaymentController extends BaseController
{
    protected $paymentModel;
    protected $borrowingModel;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->borrowingModel = new BorrowingModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Riwayat Pembayaran',
            'payments' => $this->paymentModel->getPaymentsDetailed()
        ];
        return view('payments/index', $data);
    }

    public function show($id)
    {
        $payment = $this->paymentModel->select('payments.*, borrowings.borrow_date, borrowings.due_date, books.title as book_title, members.name as member_name, members.member_code')
                                      ->join('borrowings', 'borrowings.id = payments.borrowing_id', 'left')
                                      ->join('books', 'books.id = borrowings.book_id', 'left')
                                      ->join('members', 'members.id = borrowings.member_id', 'left')
                                      ->find($id);

        if (!$payment) {
            return redirect()->to('/payments');
        }

        $data = [
            'title' => 'Detail Pembayaran',
            'payment' => $payment
        ];
        return view('payments/show', $data);
    }

    public function create($borrowing_id = null)
    {
        $borrowing = null;
        $amount = 0;
        if ($borrowing_id) {
            $borrowing = $this->borrowingModel->select('borrowings.*, books.title as book_title, members.name as member_name')
                                             ->join('books', 'books.id = borrowings.book_id')
                                             ->join('members', 'members.id = borrowings.member_id')
                                             ->find($borrowing_id);
            if ($borrowing) {
                $amount = $borrowing['fine'];
            }
        }

        $data = [
            'title' => 'Input Pembayaran',
            'borrowing' => $borrowing,
            'borrowing_id' => $borrowing_id,
            'amount' => $amount,
            // Only show active/unpaid borrowings if not specified
            'borrowings' => $this->borrowingModel->select('borrowings.id, books.title, members.name')
                                                ->join('books', 'books.id = borrowings.book_id')
                                                ->join('members', 'members.id = borrowings.member_id')
                                                ->findAll()
        ];
        return view('payments/create', $data);
    }

    public function store()
    {
        $borrowing_id = $this->request->getVar('borrowing_id');
        $this->paymentModel->save([
            'borrowing_id' => $borrowing_id ?: null,
            'payment_date' => $this->request->getVar('payment_date'),
            'payment_type' => $this->request->getVar('payment_type'),
            'amount' => $this->request->getVar('amount'),
            'payment_method' => $this->request->getVar('payment_method'),
            'description' => $this->request->getVar('description')
        ]);

        if ($borrowing_id) {
            $this->borrowingModel->update($borrowing_id, ['fine' => 0]);
        }

        session()->setFlashdata('success', 'Pembayaran berhasil dicatat.');
        return redirect()->to('/payments');
    }

    public function edit($id)
    {
        $payment = $this->paymentModel->find($id);
        $data = [
            'title' => 'Edit Pembayaran',
            'payment' => $payment,
            'borrowings' => $this->borrowingModel->select('borrowings.id, books.title, members.name')
                                                ->join('books', 'books.id = borrowings.book_id')
                                                ->join('members', 'members.id = borrowings.member_id')
                                                ->findAll()
        ];
        return view('payments/edit', $data);
    }

    public function update($id)
    {
        $this->paymentModel->update($id, [
            'borrowing_id' => $this->request->getVar('borrowing_id') ?: null,
            'payment_date' => $this->request->getVar('payment_date'),
            'payment_type' => $this->request->getVar('payment_type'),
            'amount' => $this->request->getVar('amount'),
            'payment_method' => $this->request->getVar('payment_method'),
            'description' => $this->request->getVar('description')
        ]);

        session()->setFlashdata('success', 'Data pembayaran berhasil diupdate.');
        return redirect()->to('/payments');
    }

    public function delete($id)
    {
        $this->paymentModel->delete($id);
        session()->setFlashdata('success', 'Data pembayaran berhasil dihapus.');
        return redirect()->to('/payments');
    }
}
