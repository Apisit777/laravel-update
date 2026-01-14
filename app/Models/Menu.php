<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    public $timestamps = false;
    protected $guarded = [];
    public function getMenuRelation()
    {
        return $this->hasMany(MenuRelation::class, 'menu_id', 'id')
            ->leftJoin('sub_menus', 'menu_relations.sub_menu_id', '=', 'sub_menus.id');
    }
    public function getSubMenu()
    {
        return $this->belongsToMany(SubMenu::class, 'menu_relations');
    }
    public function getSubMenuLeft()
    {
        return $this->hasMany(SubMenu::class, 'menu_id', 'id');
    }
    public function submenus()
    {
        return $this->hasMany(SubMenu::class, 'menu_id', 'id');
    }
    public function getPermissionSubmenus()
    {
        return $this->hasMany(SubMenu::class, 'menu_id', 'id')
            ->leftJoin('menu_relations', 'sub_menus.id', '=', 'menu_relations.sub_menu_id');
    }
}
