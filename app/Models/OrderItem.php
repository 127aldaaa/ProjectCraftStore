<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function produk()
    {
        return $this->belongsTo(ProjectCraftStore::class, 'project_craft_store_id');
    }
}