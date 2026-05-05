<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\MemberModel;
use App\Models\BorrowingModel;
use App\Models\CategoryModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookModel = new BookModel();
        $memberModel = new MemberModel();
        $borrowModel = new BorrowingModel();
        $categoryModel = new CategoryModel();

        // Get search queries
        $searchBook = $this->request->getGet('search_book');
        $searchMember = $this->request->getGet('search_member');

        $data = [
            'title' => 'Dashboard Perpustakaan',
            'total_books' => $bookModel->countAllResults(),
            'total_members' => $memberModel->countAllResults(),
            'active_borrowings' => $borrowModel->where('status', 'borrowed')->countAllResults(),
            'total_categories' => $categoryModel->countAllResults(),

            // Search or default recent books
            'status_books' => $searchBook
                ? $bookModel->like('title', $searchBook)->select('title, stock')->findAll()
                : $bookModel->select('title, stock')->limit(10)->findAll(),

            // Search or default members
            'status_members' => $searchMember
                ? $memberModel->like('name', $searchMember)->select('name, status')->findAll()
                : $memberModel->select('name, status')->limit(10)->findAll(),

            'search_book' => $searchBook,
            'search_member' => $searchMember,
            'recent_books' => $bookModel->orderBy('created_at', 'DESC')->limit(5)->findAll(),
        ];

        return view('dashboard/index', $data);
    }
}
