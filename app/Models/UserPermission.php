<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPermission extends Model
{
    protected $table = 'user_permissions';
    protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = true;

    public function roles()
    {
        return $this->belongsTo(Role::class, 'role_id', 'id');
    }
}
