<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blogs extends Model
{
    use HasFactory;
    protected $table='blogs';

    protected $fillable=[
        'id',
        'title',
        'image',
        'description',
        'content'
    ];
    public $timestamps = false;
}
