<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table         = 'sis_students';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['student_number', 'full_name', 'email', 'enrolled_on', 'is_active'];
}
