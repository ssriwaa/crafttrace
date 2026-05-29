<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCrafts extends Migration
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

            'material_id' => [

                'type' => 'INT',

                'constraint' => 11

            ],

            'nama_produk' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ],

            'teknik' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ],

            'tanggal_produksi' => [

                'type' => 'DATE'

            ],

            'foto_produk' => [

                'type' => 'VARCHAR',

                'constraint' => 255,

                'null' => true

            ],

            'pengrajin' => [

                'type' => 'VARCHAR',

                'constraint' => 100

            ]

        ]);

        $this->forge->addKey('id', true);

        $this->forge->createTable('crafts');
    }

    public function down()
    {
        $this->forge->dropTable('crafts');
    }
}