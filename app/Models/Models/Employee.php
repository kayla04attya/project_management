<?php

namespace App\Models\Models;

use App\Models\Models\Role;
use App\Models\Models\Division;
use App\Models\Models\Skill;
use App\Models\Setting\Roles;
use App\Models\Transaction\Timeline;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;


class Employee extends Authenticatable 
{
    use SoftDeletes;  // jika tabel m_employee punya deleted_at
    use HasFactory;
    
    protected $fillable = [
        'code',
        'name',
        'email',
        'password',
        'divisi_id',
        'roles_id',
        'address',
        'phone',
        'certificate',
        'active',
        'picture',
        'created_at', 
        'created_by',
        'updated_by',
        'updated_at',
        'deleted_by',
    ];

    protected $guarded = []; 
    protected $table = 'm_employee';
    use HasApiTokens, HasFactory, Notifiable;
    public $timestamps = false;

    public function division()  { return $this->belongsTo(Division::class,'divisi_id'); }
    public function role()      { return $this->belongsTo(Role::class,'roles_id'); }
    public function skills()    { return $this->belongsToMany(Skill::class, 'employee_skill'); }

}
