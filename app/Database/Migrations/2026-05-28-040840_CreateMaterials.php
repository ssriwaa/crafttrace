<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMaterials extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [

                'type' => 'INT',

                'constraint' => 11,

                'unsigned' => true,

                'auto_increment' => true

            ],

            'supplier_id' => [

                'type' => 'INT',

                'constraint' => 11

            ],

            'nama_bahan' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ],

            'warna' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ],

            'asal_bahan' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ],

            'batch_code' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ],

            'created_at' => [

                'type' => 'DATETIME',

                'null' => true

            ]

        ]);

        $this->forge->addKey('id', true);

        $this->forge->createTable('materials');
    }

    public function down()
    {
        $this->forge->dropTable('materials');
    }
}