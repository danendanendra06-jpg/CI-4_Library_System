<?php

namespace App\Controllers;

use App\Models\MemberModel;

class MemberController extends BaseController
{
    protected $memberModel;

    public function __construct()
    {
        $this->memberModel = new MemberModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Daftar Member',
            'members' => $this->memberModel->findAll()
        ];
        return view('members/index', $data);
    }

    public function show($id)
    {
        $data = [
            'title' => 'Detail Member',
            'member' => $this->memberModel->find($id)
        ];
        return view('members/show', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Member'];
        return view('members/create', $data);
    }

    public function store()
    {
        $this->memberModel->save([
            'member_code' => $this->request->getVar('member_code'),
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
            'phone' => $this->request->getVar('phone'),
            'address' => $this->request->getVar('address'),
            'status' => $this->request->getVar('status')
        ]);
        session()->setFlashdata('success', 'Member berhasil ditambahkan.');
        return redirect()->to('/members');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Member',
            'member' => $this->memberModel->find($id)
        ];
        return view('members/edit', $data);
    }

    public function update($id)
    {
        $this->memberModel->update($id, [
            'member_code' => $this->request->getVar('member_code'),
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
            'phone' => $this->request->getVar('phone'),
            'address' => $this->request->getVar('address'),
            'status' => $this->request->getVar('status')
        ]);
        session()->setFlashdata('success', 'Member berhasil diupdate.');
        return redirect()->to('/members');
    }

    public function delete($id)
    {
        $this->memberModel->delete($id);
        session()->setFlashdata('success', 'Member berhasil dihapus.');
        return redirect()->to('/members');
    }
}
