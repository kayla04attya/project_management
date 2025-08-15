<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Models\Employee;

class Skill extends Model
{
    /** tabel fisik di DB */
    protected $table = 'm_skill';
    public    $timestamps = false;

    /** kolom yang boleh di-isi mass-assignment */
    protected $fillable = [
        'name',
        'description',
        'created_by',
    ];

    /** =======================
     *  Relasi
     *  ======================= */

    // pembuat skill (optional)
    public function creator()                // pembuat skill
    {
        return $this->belongsTo(Employee::class, 'created_by');
    }

    // many-to-many: employee_skill ( skill_id , employee_id )
    public function employees()
    {
        return $this->belongsToMany(
                    Employee::class,
                    'employee_skill',
                    'skill_id',
                    'employee_id'
                )->withTimestamps();
    }
}
