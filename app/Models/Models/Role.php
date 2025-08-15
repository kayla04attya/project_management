<?php

namespace App\Models\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Models\Employee;

class Role extends Model
{
    use SoftDeletes;           // karena tabel punya deleted_at

    protected $table = 'm_roles';

    protected $fillable = [
        'code',
        'name',
        'created_by',
        'updated_by',
        'inactive_date',
        'inactive_by',
        'deleted_by',
        'deleted_status',
    ];

    /** tipe data/konversi otomatis */
    protected $casts = [
        'inactive_date'  => 'datetime',
        'deleted_status' => 'boolean',
    ];

    /** =======================
     *  Relasi
     *  ======================= */

    // satu role dimiliki banyak employee
    public function employees()
    {
        return $this->hasMany(employee::class, 'roles_id');
    }

    public function creator()
    {
        return $this->belongsTo(employee::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(employee::class, 'updated_by');
    }
}
