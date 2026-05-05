<?php

namespace App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;
use App\Models\UserModel;

class AuthTest extends CIUnitTestCase
{
    use FeatureTestTrait, DatabaseTestTrait;

    // Properti ini memaksa database untuk di-refresh setiap kali test dijalankan
    protected $refresh = true;
    protected $namespace = 'App';

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan data user untuk testing
        $model = new UserModel();
        $model->save([
            'username' => 'testuser',
            'email'    => 'test@example.com',
            'password' => password_hash('password123', PASSWORD_DEFAULT),
            'role'     => 'admin'
        ]);
    }

    /**
     * Test Login dengan kredensial yang benar
     */
    public function testLoginValid()
    {
        // Melakukan request POST ke route /login/auth (sesuai routes.php)
        $result = $this->post('login/auth', [
            'email'    => 'test@example.com',
            'password' => 'password123'
        ]);

        // Memastikan redirect ke dashboard jika berhasil
        $result->assertRedirectTo('/dashboard');
        
        // Memastikan session memiliki data login
        $result->assertSessionHas('logged_in', true);
        $result->assertSessionHas('username', 'testuser');
    }

    /**
     * Test Login dengan password salah
     */
    public function testLoginInvalidPassword()
    {
        $result = $this->post('login/auth', [
            'email'    => 'test@example.com',
            'password' => 'salahpassword'
        ]);

        // Memastikan redirect kembali ke halaman login
        $result->assertRedirectTo('/login');
        
        // Memastikan ada pesan error di flashdata
        $result->assertSessionHas('msg', 'Password Salah');
    }

    /**
     * Test Login dengan email yang tidak terdaftar
     */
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
