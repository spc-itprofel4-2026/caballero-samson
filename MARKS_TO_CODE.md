# From marks to code

1. Which file is the marking model, and why are the marks not written
   inside the model file?

   The first marking model is `app/PIM/student.marks.json` (and the second marking model is `app/PIM/student.marksB.json`). The marks are not written inside `app/PIM/student.json` because `student.json` is the Platform Independent Model (PIM) for the `Student` concept in our Student Information System (SIS). Platform choices such as the database table name (`sis_students`), column length limits (`20`, `100`), and unique constraints (`studentNumber`) belong to the target database platform, not to the business concept itself. Keeping marks in a separate file lets us reuse the exact same `app/PIM/student.json` model with different marking files to generate different database schemas.

2. Which mark selected a rule, and which marks provided a value?
   Name the mark and where it goes.

   - **Rule selection mark:** `unique` (set to `true` on the `studentNumber` field in `app/PIM/student.marks.json`, and on `email` in `app/PIM/student.marksB.json`). When `true`, it selects the unique key rule so the generator adds `$this->forge->addUniqueKey('student_number');` in the migration and `UNIQUE` in the SQL script.
   - **Value provider marks:**
     - `tableName` goes on the entity (`Student`) and supplies the exact table name (`sis_students` in `student.marks.json` and `portal_student_records` in `student.marksB.json`) used in `createTable(...)`, `dropTable(...)`, `protected $table`, and `CREATE TABLE ...`.
     - `size` goes on a `text` field (`studentNumber` with `20` and `fullName` with `100` in `student.marks.json`; `fullName` with `150` and `email` with `120` in `student.marksB.json`) and supplies the integer column length for `constraint` in the migration and `VARCHAR(...)` in the SQL script.

3. Trace table. Fill one row for every mark in your first marking file.

   | Mark | Target | Value | Where it shows in the generated code |
   |------|--------|-------|--------------------------------------|
   | `tableName` | `Student` | `"sis_students"` | `app/Database/Migrations/2026-12-01-034217_CreateStudentTable.php` lines 21 (`$this->forge->createTable('sis_students');`) and 26 (`$this->forge->dropTable('sis_students');`); `app/Models/StudentModel.php` line 9 (`protected $table = 'sis_students';`); `writable/generated/sis_students.sql` line 1 (`CREATE TABLE sis_students (`) |
   | `unique` | `studentNumber` | `true` | `app/Database/Migrations/2026-12-01-034217_CreateStudentTable.php` line 20 (`$this->forge->addUniqueKey('student_number');`); `writable/generated/sis_students.sql` line 3 (`student_number VARCHAR(20) NOT NULL UNIQUE,`) |
   | `size` | `studentNumber` | `20` | `app/Database/Migrations/2026-12-01-034217_CreateStudentTable.php` line 13 (`'student_number' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],`); `writable/generated/sis_students.sql` line 3 (`student_number VARCHAR(20) NOT NULL UNIQUE,`) |
   | `size` | `fullName` | `100` | `app/Database/Migrations/2026-12-01-034217_CreateStudentTable.php` line 14 (`'full_name' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],`); `writable/generated/sis_students.sql` line 4 (`full_name VARCHAR(100) NOT NULL,`) |

4. The model file did not change between the first and second marking
   files. What changed in the output?

   All five columns (`student_number`, `full_name`, `email`, `enrolled_on`, `is_active`) stayed the same because they come from `app/PIM/student.json`. Between `writable/generated/sis_students.sql` (from `app/PIM/student.marks.json`) and `writable/generated/portal_student_records.sql` (from `app/PIM/student.marksB.json`), three things changed because of the marks:
   - The output filename and SQL table name changed from `sis_students` (`sis_students.sql`) to `portal_student_records` (`portal_student_records.sql`).
   - The `UNIQUE` constraint moved from `student_number` to `email`.
   - The `VARCHAR` column sizes changed: `student_number` reverted from `VARCHAR(20)` to the default `VARCHAR(255)`, `full_name` changed from `VARCHAR(100)` to `VARCHAR(150)`, and `email` changed from the default `VARCHAR(255)` to `VARCHAR(120)`.

5. Which marks in Part 3 of your Marking Models Documentation match the
   marks in your marking file? If any are different, say why.

   All four marks in `app/PIM/student.marks.json` align with the Student Information System (SIS) `Student` entity marking design: `tableName = "sis_students"` on `Student`, `unique = true` on `studentNumber`, `size = 20` on `studentNumber`, and `size = 100` on `fullName`. The `email` field was intentionally left without a `size` mark in the first marking file so it keeps the default `VARCHAR(255)` length and demonstrates how unmarked text fields fall back to the generator's default mapping rule.
