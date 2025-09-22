<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;
    protected $table='country';

    protected $fillable=[
        'id',
        'name'
    ];
    public $timestamps = false;
}
