<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'borrowing_id' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true
            ],
            'payment_date' => [
                'type' => 'DATE'
            ],
            'payment_type' => [
                'type' => 'ENUM',
                'constraint' => ['sewa', 'denda', 'perpanjangan'],
            ],
            'amount' => [
                'type' => 'DECIMAL',
                'constraint' => '10,2',
            ],
            'payment_method' => [
                'type' => 'ENUM',
                'constraint' => ['cash', 'transfer', 'QRIS'],
                'default' => 'cash'
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('borrowing_id', 'borrowings', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('payments');
    }

    public function down()
    {
        $this->forge->dropTable('payments');
    }
}
