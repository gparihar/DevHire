<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class AddIntegrityConstraintsToStudents extends Migration
{
    public function up()
    {
        // 1. Safety Check: Verify no duplicate user_id records exist
        $duplicates = $this->db->query("
            SELECT user_id, COUNT(*) as cnt 
            FROM students 
            GROUP BY user_id 
            HAVING cnt > 1
        ")->getResultArray();

        if (! empty($duplicates)) {
            throw new RuntimeException('Cannot add UNIQUE constraint: duplicate user_id records found in students table.');
        }

        // 2. Safety Check: Verify no orphaned user_id records exist (user_id not in users.id)
        $orphans = $this->db->query("
            SELECT s.id, s.user_id 
            FROM students s 
            LEFT JOIN users u ON u.id = s.user_id 
            WHERE u.id IS NULL
        ")->getResultArray();

        if (! empty($orphans)) {
            throw new RuntimeException('Cannot add FOREIGN KEY constraint: orphaned user_id records found in students table.');
        }

        // 3. Drop existing non-unique index on user_id if present
        $indexQuery = $this->db->query("
            SHOW INDEX FROM students WHERE Key_name = 'user_id' AND Non_unique = 1
        ")->getResultArray();

        if (! empty($indexQuery)) {
            $this->db->query("ALTER TABLE students DROP INDEX user_id");
        }

        // 4. Add UNIQUE constraint on students.user_id
        $this->db->query("ALTER TABLE students ADD UNIQUE KEY students_user_id_unique (user_id)");

        // 5. Add FOREIGN KEY constraint from students.user_id to users.id with CASCADE
        $this->db->query("
            ALTER TABLE students 
            ADD CONSTRAINT fk_students_user_id 
            FOREIGN KEY (user_id) REFERENCES users (id) 
            ON DELETE CASCADE 
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        // 1. Drop foreign key constraint
        $this->db->query("ALTER TABLE students DROP FOREIGN KEY fk_students_user_id");

        // 2. Drop unique constraint
        $this->db->query("ALTER TABLE students DROP INDEX students_user_id_unique");

        // 3. Re-add original non-unique index on user_id
        $this->db->query("ALTER TABLE students ADD KEY user_id (user_id)");
    }
}
