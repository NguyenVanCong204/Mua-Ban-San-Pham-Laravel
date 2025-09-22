<?php

namespace App\Models\Member;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rates extends Model
{
    use HasFactory;
    protected $table='rates';
    protected $fillable=[
        'id',
        'rate',
        'user_id',
        'blog_id',
        'created_at',
        'updated_at'
    ];
}
