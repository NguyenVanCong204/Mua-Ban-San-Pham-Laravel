<?php

namespace App\Models\Member;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comments extends Model
{
    use HasFactory;
    protected $table='commemts';
    protected $fillable=[
        'id',
        'comment',
        'user_id',
        'blog_id',
        'avatar',
        'name',
        'level',
        'created_at',
        'updated_at'
    ];
}
