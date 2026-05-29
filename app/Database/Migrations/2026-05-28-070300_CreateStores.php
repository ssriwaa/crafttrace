<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStores extends Migration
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

            'craft_id' => [

                'type' => 'INT',

                'constraint' => 11

            ],

            'nama_toko' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ],

            'lokasi' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ],

            'harga' => [

                'type' => 'INT',

                'constraint' => 11

            ]

        ]);

        $this->forge->addKey('id', true);

        $this->forge->createTable('stores');
    }

    public function down()
    {
        $this->forge->dropTable('stores');
    }
}