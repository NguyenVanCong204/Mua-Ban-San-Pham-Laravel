<?php

namespace App\Models\Admin;

use App\Models\Member\Products;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brands extends Model
{
    use HasFactory;
    protected $table='brands';

    protected $fillable=[
        'id',
        'name'
    ];
    public function products()
    {
        return $this->hasMany(Products::class, 'brand_id');
    }
}
