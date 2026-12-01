<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStudentTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'student_number' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],
            'full_name' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'email' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'enrolled_on' => ['type' => 'DATE', 'null' => false],
            'is_active' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('student_number');
        $this->forge->createTable('sis_students');
    }

    public function down()
    {
        $this->forge->dropTable('sis_students');
    }
}
