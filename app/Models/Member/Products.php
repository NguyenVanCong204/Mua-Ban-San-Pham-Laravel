<?php

namespace App\Models\Member;

use App\Models\Admin\Brands;
use App\Models\Admin\Categorys;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    protected $table='products';
    protected $fillable=[
        'id',
        'user_id',
        'name',
        'price',
        'category_id',
        'brand_id',
        'status',
        'sale',
        'company',
        'avatar',
        'created_at',
        'updated_at'
    ];

    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brand_id');
    }

    public function category()
    {
        return $this->belongsTo(Categorys::class, 'category_id');
    }
}
