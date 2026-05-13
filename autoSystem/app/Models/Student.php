<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'group', 'email','age', 'specialty', 'gpa'];
//    protected $table = "Students";
//    protected $primaryKey = 'student_id';
}
