<?php

namespace App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\UserModel;

class AuthTest extends CIUnitTestCase
{
    use FeatureTestTrait, DatabaseTestTrait;


    protected $refresh = true;
    protected $namespace = 'App';

    protected function setUp(): void
    {
        parent::setUp();


        $model = new UserModel();
        $model->save([
            'username' => 'testuser',
            'email'    => 'test@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role'     => 'admin'
        ]);
    }


    public function testLoginValid()
    {

        $result = $this->post('login/auth', [
            'email'    => 'test@example.com',
            'password' => 'password123'
        ]);


        $result->assertRedirectTo('/dashboard');


        $result->assertSessionHas('logged_in', true);
        $result->assertSessionHas('username', 'testuser');
    }


    public function testLoginInvalidPassword()
    {
        $result = $this->post('login/auth', [
            'email'    => 'test@example.com',
            'password' => 'salahpassword'
        ]);


        $result->assertRedirectTo('/login');


        $result->assertSessionHas('msg', 'Password Salah');
    }


    public function testLoginEmailNotFound()
    {
        $result = $this->post('login/auth', [
            'email'    => 'nonexistent@example.com',
            'password' => 'password123'
        ]);

        $result->assertRedirectTo('/login');
        $result->assertSessionHas('msg', 'Email tidak ditemukan');
    }
}
