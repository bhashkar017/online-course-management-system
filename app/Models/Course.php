<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'code',
        'description',
        'department_id',
        'professor_id',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function professor()
    {
        return $this->belongsTo(User::class, 'professor_id');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class)->orderBy('due_date');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function studentsEnrolled()
    {
        return $this->belongsToMany(User::class, 'enrollments');
    }

    public function discussions()
    {
        return $this->hasMany(Discussion::class);
    }
}
