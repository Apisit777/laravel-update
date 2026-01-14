<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuRelation extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $guarded = [];

    public function getMenu()
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'id');
    }
    public function getSubMenu()
    {
        return $this->hasMany(SubMenu::class, 'menu_relation_id', 'id');
    }
    public function getPosition()
    {
        return $this->hasOne(Role::class, 'id', 'role_id');
    }
}
