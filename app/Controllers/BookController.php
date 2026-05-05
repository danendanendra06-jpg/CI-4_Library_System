<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\CategoryModel;

class BookController extends BaseController
{
    protected $bookModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->bookModel = new BookModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Buku',
            'books' => $this->bookModel->getBooksWithCategory()
        ];
        return view('books/index', $data);
    }

    public function show($id)
    {
        $data = [
            'title' => 'Detail Buku',
            'book' => $this->bookModel->select('books.*, categories.name as category_name')
                             ->join('categories', 'categories.id = books.category_id')
                             ->find($id)
        ];
        return view('books/show', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Buku',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('books/create', $data);
    }

    public function store()
    {
        $imageFile = $this->request->getFile('image');
        $imageName = 'default.jpg';
        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move('uploads/books', $imageName);
        }

        $this->bookModel->save([
            'category_id' => $this->request->getVar('category_id'),
            'title' => $this->request->getVar('title'),
            'author' => $this->request->getVar('author'),
            'publisher' => $this->request->getVar('publisher'),
            'isbn' => $this->request->getVar('isbn'),
            'year' => $this->request->getVar('year'),
            'stock' => $this->request->getVar('stock'),
            'description' => $this->request->getVar('description'),
            'image' => $imageName
        ]);
        session()->setFlashdata('success', 'Buku berhasil ditambahkan.');
        return redirect()->to('/books');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Buku',
            'book' => $this->bookModel->find($id),
            'categories' => $this->categoryModel->findAll()
        ];
        return view('books/edit', $data);
    }

    public function update($id)
    {
        $book = $this->bookModel->find($id);
        $imageFile = $this->request->getFile('image');
        $imageName = $book['image'];

        if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
            $imageName = $imageFile->getRandomName();
            $imageFile->move('uploads/books', $imageName);
            if ($book['image'] != 'default.jpg' && file_exists('uploads/books/' . $book['image'])) {
                unlink('uploads/books/' . $book['image']);
            }
        }

        $this->bookModel->update($id, [
            'category_id' => $this->request->getVar('category_id'),
            'title' => $this->request->getVar('title'),
            'author' => $this->request->getVar('author'),
            'publisher' => $this->request->getVar('publisher'),
            'isbn' => $this->request->getVar('isbn'),
            'year' => $this->request->getVar('year'),
            'stock' => $this->request->getVar('stock'),
            'description' => $this->request->getVar('description'),
            'image' => $imageName
        ]);
        session()->setFlashdata('success', 'Buku berhasil diupdate.');
        return redirect()->to('/books');
    }

    public function delete($id)
    {
        $book = $this->bookModel->find($id);
        if ($book['image'] != 'default.jpg' && file_exists('uploads/books/' . $book['image'])) {
            unlink('uploads/books/' . $book['image']);
        }
        $this->bookModel->delete($id);
        session()->setFlashdata('success', 'Buku berhasil dihapus.');
        return redirect()->to('/books');
    }
}
