<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Kategori',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('categories/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Kategori'];
        return view('categories/create', $data);
    }

    public function store()
    {
        $this->categoryModel->save([
            'name' => $this->request->getVar('name'),
            'description' => $this->request->getVar('description')
        ]);
        session()->setFlashdata('success', 'Kategori berhasil ditambahkan.');
        return redirect()->to('/categories');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Kategori',
            'category' => $this->categoryModel->find($id)
        ];
        return view('categories/edit', $data);
    }

    public function update($id)
    {
        $this->categoryModel->update($id, [
            'name' => $this->request->getVar('name'),
            'description' => $this->request->getVar('description')
        ]);
        session()->setFlashdata('success', 'Kategori berhasil diupdate.');
        return redirect()->to('/categories');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        session()->setFlashdata('success', 'Kategori berhasil dihapus.');
        return redirect()->to('/categories');
    }
}
