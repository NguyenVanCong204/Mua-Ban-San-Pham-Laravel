<?php

namespace App\Models\Admin;

use App\Models\Member\Products;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorys extends Model
{
    use HasFactory;
    protected $table='categorys';

    protected $fillable=[
        'id',
        'name'
    ];

    public function products()
    {
        return $this->hasMany(Products::class, 'category_id');
    }
}
